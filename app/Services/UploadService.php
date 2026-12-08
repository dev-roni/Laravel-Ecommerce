<?php
// app/Services/ImageUploadService.php

namespace App\Services;

use finfo;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImageUploadService
{
    private const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];

    /**
     * ছবি যাচাই করে, নতুন করে encode করে, random নামে সংরক্ষণ করে।
     * ফেরত দেয় disk-relative path, যেমন: products/9f1c...webp
     */
    public function store(UploadedFile $file, string $dir, string $field = 'image'): string
    {
        $cfg = config('uploads');

        // কোন folder-এ রাখা যাবে তা কোড ঠিক করে, ব্যবহারকারী নয়
        if (!in_array($dir, $cfg['directories'], true)) {
            throw new \InvalidArgumentException("Upload directory not allowed: {$dir}");
        }

        $path = $file->getRealPath();

        if (!$file->isValid() || !$path || !is_file($path)) {
            $this->fail($field, 'ফাইল আপলোড সম্পন্ন হয়নি। আবার চেষ্টা করুন।');
        }

        // ১. ফাইলের আকার
        if (filesize($path) > $cfg['max_bytes']) {
            $this->fail($field, 'ছবির সাইজ সর্বোচ্চ ' . round($cfg['max_bytes'] / 1048576) . ' MB হতে পারবে।');
        }

        // ২. আসল MIME type (নাম বা extension নয়, ফাইলের ভেতরের অংশ দেখে)
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);

        if (!in_array($mime, self::ALLOWED_MIMES, true)) {
            $this->fail($field, 'শুধু JPG, PNG বা WebP ছবি গ্রহণযোগ্য।');
        }

        // ৩. পিক্সেল সীমা — শুধু header পড়ে, ছবি decode করার আগেই
        $info = @getimagesize($path);

        if ($info === false) {
            $this->fail($field, 'ছবিটি পড়া যাচ্ছে না। অন্য ফাইল দিন।');
        }

        [$width, $height] = $info;

        if ($width < $cfg['min_side'] || $height < $cfg['min_side']) {
            $this->fail($field, "ছবি অন্তত {$cfg['min_side']}×{$cfg['min_side']} পিক্সেলের হতে হবে।");
        }

        if ($width * $height > $cfg['max_pixels']) {
            $this->fail($field, 'ছবির রেজোলিউশন অনেক বেশি। ছোট করে আবার দিন।');
        }

        // ৪. decode
        $image = @imagecreatefromstring((string) file_get_contents($path));

        if (!$image instanceof GdImage) {
            $this->fail($field, 'ছবিটি নষ্ট বা অসমর্থিত।');
        }

        // ৫. EXIF অনুযায়ী ঘোরানো (re-encode করলে tag মুছে যায়, তাই আগে pixel ঘুরিয়ে নিতে হয়)
        if ($mime === 'image/jpeg') {
            $image = $this->applyOrientation($image, $path);
        }

        // ৬. বড় হলে ছোট করা
        $image = $this->scaleDown($image, (int) $cfg['max_dimension']);

        // ৭. নতুন করে encode — metadata ও ফাইলের ভেতরে লুকানো বাড়তি ডেটা বাদ যায়
        [$binary, $ext] = $this->encode($image, $mime, (int) $cfg['quality']);

        // ৮. নাম আমরা বানাই, ব্যবহারকারীর দেওয়া নাম কখনো নয়
        $stored = $dir . '/' . Str::uuid() . '.' . $ext;

        Storage::disk('public')->put($stored, $binary);

        return $stored;
    }

    public function delete(?string $path): void
    {
        if (!$path || str_contains($path, '..')) {
            return;
        }

        $top = explode('/', $path)[0];

        if (!in_array($top, config('uploads.directories'), true)) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    public function deleteMany(array $paths): void
    {
        foreach ($paths as $path) {
            $this->delete($path);
        }
    }

    // ── helpers ─────────────────────────────────────

    private function applyOrientation(GdImage $image, string $path): GdImage
    {
        if (!function_exists('exif_read_data')) {
            return $image; // php.ini-তে extension=exif চালু করুন
        }

        $orientation = @exif_read_data($path)['Orientation'] ?? 1;

        $rotated = match ($orientation) {
            3       => imagerotate($image, 180, 0),
            6       => imagerotate($image, -90, 0),
            8       => imagerotate($image, 90, 0),
            default => $image,
        };

        return $rotated ?: $image;
    }

       private function scaleDown(GdImage $image, int $max): GdImage
    {
        $w = imagesx($image);
        $h = imagesy($image);

        if ($w <= $max && $h <= $max) {
            return $image;
        }

        $ratio = min($max / $w, $max / $h);
        $nw    = max(1, (int) round($w * $ratio));
        $nh    = max(1, (int) round($h * $ratio));

        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        imagecopyresampled($dst, $image, 0, 0, 0, 0, $nw, $nh, $w, $h);

        return $dst;
    }

        private function encode(GdImage $image, string $sourceMime, int $quality): array
    {
        // 8-bit PNG (palette) সরাসরি WebP হয় না
        if (!imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();

        if (function_exists('imagewebp')) {
            imagewebp($image, null, $quality);
            $ext = 'webp';
        } elseif ($sourceMime === 'image/png') {
            imagepng($image, null, 6);
            $ext = 'png';
        } else {
            imagejpeg($image, null, $quality);
            $ext = 'jpg';
        }

        return [ob_get_clean(), $ext];
    }
    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}