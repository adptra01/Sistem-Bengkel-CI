<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    public string $defaultGroup = 'cashier';

    public array $groups = [
        'owner' => [
            'title'       => 'Owner',
            'description' => 'Pemilik bengkel. Akses penuh ke seluruh modul.',
        ],
        'cashier' => [
            'title'       => 'Kasir',
            'description' => 'Kasir. Akses operasional terbatas sesuai analys.md.',
        ],
    ];

    public array $permissions = [
        'admin.access'        => 'Akses area administrasi',
        'users.manage'        => 'Kelola pengguna',
        'reports.view'        => 'Lihat laporan keuangan',
        'stock.adjust'        => 'Penyesuaian stok',
        'master.delete'       => 'Hapus master data',
        'activity.view'       => 'Lihat activity log',
    ];

    public array $matrix = [
        'owner' => [
            'admin.*',
            'users.*',
            'reports.*',
            'stock.*',
            'master.*',
            'activity.*',
        ],
        'cashier' => [],
    ];
}
