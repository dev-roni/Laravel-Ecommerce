<?php
// app/Support/ImageRules.php

namespace App\Support;

class ImageRules
{
    // ফর্মে দ্রুত ও ভদ্র error দেওয়ার জন্য। আসল পাহারাদার service।
    public static function single(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'file',
            'image',
            'mimetypes:image/jpeg,image/png,image/webp',
            'max:' . (int) (config('uploads.max_bytes') / 1024),
        ];
    }
}