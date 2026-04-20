<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Ảnh hero trang đăng nhập / đăng ký
    |--------------------------------------------------------------------------
    |
    | Mặc định dùng cùng URL như file Thiết kế/login_registration_silent_atelier/code.html
    | (Google hosted). Có thể ghi đè bằng AUTH_HERO_IMAGE_URL trong .env.
    |
    */
    'auth_hero_image_url' => env(
        'AUTH_HERO_IMAGE_URL',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuDuhoQPHeYgsSVqcdI-yeaNJ0WfCtYMKvliUM0wrVORtvoFjteBVetDsTeBZ7H2UAdEmyYF3rphuojb09Z4YhroMp5eSrOScAevYkIX82PfmERTLl1EcFvDBKPDzlVkMbuuxByb0NgOcarI1AfQ7Y7vPrq5UMgtydX4FL1Q5qdFDmBJxkJuxXbghUcdZvaLr-jizvSxImlA6gRqDZBltL8rA9Hu6FG1qxQQQMdkGXSWvDO_d8yh9LE9LoWWbVBhgpN5D1mj3Q4zEPav'
    ),

    /*
    |--------------------------------------------------------------------------
    | Hệ màu sản phẩm (5 màu)
    |--------------------------------------------------------------------------
    |
    | Dùng cho admin chọn màu (checkbox) và hiển thị swatch đúng màu ở product detail.
    | key = mã màu lưu trong DB (product_variants.color)
    |
    */
    'system_colors' => [
        'ONYX' => ['label' => 'Onyx', 'hex' => '#0b0b0b'],
        'IVORY' => ['label' => 'Ivory', 'hex' => '#f0edec'],
        'CHARCOAL' => ['label' => 'Charcoal', 'hex' => '#2d2d2d'],
        'MIDNIGHT_NAVY' => ['label' => 'Midnight Navy', 'hex' => '#0b1d3a'],
        'CAMEL' => ['label' => 'Camel', 'hex' => '#8b5e34'],
    ],

];
