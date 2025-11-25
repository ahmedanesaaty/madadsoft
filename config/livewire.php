<?php

return [

    'class_namespace' => 'App\\Livewire',

    'view_path' => resource_path('views/livewire'),

    'layout' => 'components.layouts.app',

    'lazy_placeholder' => null,
     
    'temporary_file_upload' => [
        'disk' => null,
        'rules' => null,
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
        ],
        'max_upload_time' => 5,
        'cleanup' => true,
    ],

    'render_on_redirect' => false,
    'legacy_model_binding' => false,
    'inject_assets' => true,

    'navigate' => [
        'show_progress_bar' => true,
        'progress_bar_color' => '#2299dd',
        'prefetch' => false,
        'keep_alive' => false,
    ],

    'inject_morph_markers' => true,

    'pagination_theme' => 'tailwind',

  
    'lazy_load_assets' => true,          // لا يعيد تحميل سكريبتات Livewire كل مرة
    'cache_route' => true,               // كاش للطرق
    'update_history' => false,           // يقلل تحديث الـ history
    'optimize_view_paths' => true,       // تسريع البحث عن القوالب

    'suppress_warnings' => true,
];
