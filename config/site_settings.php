<?php
// config/site_settings.php

return [

    'general' => [
        'label' => 'সাধারণ',
        'icon'  => 'bi-gear',
        'fields' => [
            'site_name' => [
                'label' => 'সাইটের নাম', 'type' => 'text',
                'default' => 'পবনবাহিকা', 'rules' => 'required|string|max:100',
            ],
            'site_tagline' => [
                'label' => 'ট্যাগলাইন', 'type' => 'text',
                'default' => 'সেরা মানের পণ্য', 'rules' => 'nullable|string|max:150',
            ],
            'logo' => [
                'label' => 'Logo', 'type' => 'image', 'default' => null,
                'help'  => 'PNG, JPG বা WEBP। সর্বোচ্চ ২ MB।',
                'rules' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            ],
            'favicon' => [
                'label' => 'Favicon', 'type' => 'image', 'default' => null,
                'help'  => 'বর্গাকার ছবি (৬৪×৬৪ বা বড়)।',
                'rules' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:512',
            ],
            'footer_text' => [
                'label' => 'Footer লেখা', 'type' => 'text',
                'default' => 'সর্বস্বত্ব সংরক্ষিত', 'rules' => 'nullable|string|max:200',
            ],
        ],
    ],

    'contact' => [
        'label' => 'যোগাযোগ',
        'icon'  => 'bi-telephone',
        'fields' => [
            'phone' => [
                'label' => 'ফোন', 'type' => 'text',
                'default' => '', 'rules' => 'nullable|string|max:20',
            ],
            'email' => [
                'label' => 'Email', 'type' => 'email',
                'default' => '', 'rules' => 'nullable|email|max:100',
            ],
            'address' => [
                'label' => 'ঠিকানা', 'type' => 'textarea',
                'default' => '', 'rules' => 'nullable|string|max:300',
            ],
            'working_hours' => [
                'label' => 'কার্যসময়', 'type' => 'text',
                'default' => '', 'rules' => 'nullable|string|max:100',
            ],
            'facebook_url' => [
                'label' => 'Facebook', 'type' => 'url',
                'default' => '', 'rules' => 'nullable|url|max:255',
            ],
            'instagram_url' => [
                'label' => 'Instagram', 'type' => 'url',
                'default' => '', 'rules' => 'nullable|url|max:255',
            ],
            'youtube_url' => [
                'label' => 'YouTube', 'type' => 'url',
                'default' => '', 'rules' => 'nullable|url|max:255',
            ],
        ],
    ],

    'shop' => [
        'label' => 'দোকান',
        'icon'  => 'bi-shop',
        'fields' => [
            'currency_symbol' => [
                'label' => 'মুদ্রার চিহ্ন', 'type' => 'text',
                'default' => '৳', 'rules' => 'required|string|max:5',
            ],
            'shipping_charge' => [
                'label' => 'Shipping charge', 'type' => 'number',
                'default' => 60, 'rules' => 'required|numeric|min:0|max:100000',
            ],
            'free_shipping_min' => [
                'label' => 'Free shipping-এর ন্যূনতম order', 'type' => 'number',
                'default' => 1000, 'rules' => 'required|numeric|min:0|max:10000000',
                'help'  => '০ দিলে free shipping বন্ধ থাকবে।',
            ],
            'low_stock_threshold' => [
                'label' => 'Low stock সীমা', 'type' => 'number',
                'default' => 5, 'rules' => 'required|integer|min:0|max:1000',
            ],
            'products_per_page' => [
                'label' => 'প্রতি পাতায় পণ্য', 'type' => 'number',
                'default' => 20, 'rules' => 'required|integer|min:4|max:100',
            ],
            'reviews_enabled' => [
                'label' => 'Review চালু', 'type' => 'boolean',
                'default' => true, 'rules' => 'required|boolean',
            ],
            'review_auto_approve' => [
                'label' => 'Review নিজে থেকে approve হবে', 'type' => 'boolean',
                'default' => true, 'rules' => 'required|boolean',
                'help'  => 'বন্ধ থাকলে admin approve না করা পর্যন্ত review দেখাবে না।',
            ],
        ],
    ],

    'payment' => [
        'label' => 'Payment ও Order',
        'icon'  => 'bi-credit-card',
        'fields' => [
            'cod_enabled' => [
                'label' => 'Cash on Delivery চালু', 'type' => 'boolean',
                'default' => true, 'rules' => 'required|boolean',
            ],
            'online_enabled' => [
                'label' => 'Online Payment চালু', 'type' => 'boolean',
                'default' => true, 'rules' => 'required|boolean',
            ],
            'min_order_amount' => [
                'label' => 'ন্যূনতম Order পরিমাণ', 'type' => 'number',
                'default' => 0, 'rules' => 'required|numeric|min:0|max:10000000',
                'help'  => '০ মানে কোনো সীমা নেই।',
            ],
            'cod_max_amount' => [
                'label' => 'COD-তে সর্বোচ্চ Order পরিমাণ', 'type' => 'number',
                'default' => 0, 'rules' => 'required|numeric|min:0|max:10000000',
                'help'  => 'এর বেশি হলে শুধু online payment। ০ মানে সীমা নেই। Fake order কমায়।',
            ],
            'order_limit_per_hour' => [
                'label' => 'একজন ঘণ্টায় সর্বোচ্চ কয়টি Order দিতে পারবে', 'type' => 'number',
                'default' => 3, 'rules' => 'required|integer|min:1|max:50',
            ],
        ],
    ],

    'seo' => [
        'label' => 'SEO',
        'icon'  => 'bi-search',
        'fields' => [
            'meta_title' => [
                'label' => 'Meta Title', 'type' => 'text',
                'default' => '', 'rules' => 'nullable|string|max:70',
            ],
            'meta_description' => [
                'label' => 'Meta Description', 'type' => 'textarea',
                'default' => '', 'rules' => 'nullable|string|max:160',
                'help'  => 'সর্বোচ্চ ১৬০ অক্ষর।',
            ],
            'meta_keywords' => [
                'label' => 'Meta Keywords', 'type' => 'text',
                'default' => '', 'rules' => 'nullable|string|max:255',
            ],
            'google_analytics_id' => [
                'label' => 'Google Analytics ID', 'type' => 'text',
                'default' => '', 'rules' => ['nullable', 'regex:/^(G|GT|UA)-[A-Za-z0-9-]+$/'],
                'help'  => 'যেমন: G-XXXXXXXXXX',
            ],
        ],
    ],

    'theme' => [
        'label' => 'রং (Theme)',
        'icon'  => 'bi-palette',
        'fields' => [
            'primary_color' => [
                'label' => 'Primary রং', 'type' => 'color',
                'default' => '#0A2540', 'rules' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            ],
            'secondary_color' => [
                'label' => 'Secondary রং', 'type' => 'color',
                'default' => '#1DA1A8', 'rules' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            ],
            'accent_color' => [
                'label' => 'Accent রং', 'type' => 'color',
                'default' => '#FF7A18', 'rules' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            ],
        ],
    ],

    'system' => [
        'label' => 'সিস্টেম',
        'icon'  => 'bi-cpu',
        'fields' => [
            'maintenance_mode' => [
                'label' => 'Maintenance Mode', 'type' => 'boolean',
                'default' => false, 'rules' => 'required|boolean',
                'help'  => 'চালু থাকলে শুধু admin সাইট দেখতে পাবে।',
            ],
            'maintenance_message' => [
                'label' => 'Maintenance বার্তা', 'type' => 'textarea',
                'default' => 'সাইটটি রক্ষণাবেক্ষণের কাজে আছে। শীঘ্রই ফিরে আসছি।',
                'rules' => 'nullable|string|max:300',
            ],
            'admin_notification_email' => [
                'label' => 'Admin Notification Email', 'type' => 'email',
                'default' => '', 'rules' => 'nullable|email|max:100',
                'help'  => 'নতুন order ও low stock-এর alert এখানে যাবে।',
            ],
        ],
    ],

];