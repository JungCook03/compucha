<?php

/*
|--------------------------------------------------------------------------
| KOMS Kombucha – nội dung sản phẩm
|--------------------------------------------------------------------------
| Màu sắc lấy từ bảng màu trong moodboard Canva.
*/

return [

    'palette' => [
        'orange' => '#FF751F',
        'yellow' => '#F5D76E',
        'brown' => '#924230',
        'green' => '#2EB94A',
        'purple' => '#8F24D1',
        'pink' => '#FF78CD',
        'cream' => '#FFF1DC',
    ],

    'flavors' => [
        'citrus' => [
            'name' => 'Citrus Sunshine',
            'short' => 'Citrus',
            'tagline' => 'Cam tươi rạng rỡ',
            'description' => 'Cam ngọt và chút vỏ quýt, chua nhẹ sảng khoái như nắng sớm.',
            'character' => 'Sunny',
            'mood' => 'Nháy mắt tinh nghịch',
            'color' => '#FF751F',
            'accent' => '#F5D76E',
            'hero' => 'linear-gradient(135deg, #FF9A3D 0%, #FF751F 55%, #FF8E2B 100%)',
            'title' => '#FFD27A',
            'can' => 'images/can-citrus.webp',
            'avatar' => 'images/char-sunny.webp',
        ],
        'passion' => [
            'name' => 'Passion Breeze',
            'short' => 'Passion',
            'tagline' => 'Chanh dây mát lành',
            'description' => 'Chanh dây thơm lừng, chua ngọt cân bằng, sủi bọt mát lạnh.',
            'character' => 'Passi',
            'mood' => 'Mọt sách tò mò',
            'color' => '#8F24D1',
            'accent' => '#F5D76E',
            'hero' => 'linear-gradient(135deg, #A33BE3 0%, #8F24D1 55%, #7A1DB8 100%)',
            'title' => '#F5D76E',
            'can' => 'images/can-passion.webp',
            'avatar' => 'images/char-passi.webp',
        ],
        'berry' => [
            'name' => 'Berry Dream',
            'short' => 'Berry',
            'tagline' => 'Quả mọng dịu êm',
            'description' => 'Dâu rừng và việt quất dịu ngọt, êm như một giấc mơ đẹp.',
            'character' => 'Berry',
            'mood' => 'Mơ màng ngủ ngon',
            'color' => '#FF78CD',
            'accent' => '#8F24D1',
            'hero' => 'linear-gradient(135deg, #FF9AD9 0%, #FF78CD 55%, #F062BD 100%)',
            'title' => '#FFE0F3',
            'can' => 'images/can-berry.webp',
            'avatar' => 'images/char-berry.webp',
        ],
    ],

];
