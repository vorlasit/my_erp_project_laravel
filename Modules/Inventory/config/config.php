<?php
return [
    'name' => 'Inventory',
    'menus' => [
        [
            'title' => 'Inventory',
            'icon'  => 'box-seam', // ใช้ Bootstrap Icons หรือ FontAwesome
            'route' => 'inventory.index',
            'sub_menus' => [
                ['title' => 'Products', 'route' => 'inventory.products.index'],
                ['title' => 'Stock Moves', 'route' => 'inventory.index'], // เปลี่ยนเป็น route ที่เหมาะสมสำหรับ moves
            ]
        ]
    ]
];