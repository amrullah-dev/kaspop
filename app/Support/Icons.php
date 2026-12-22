<?php

declare(strict_types=1);

namespace App\Support;

/** Nama ikon mengikuti Material Symbols. Font hanya memuat ikon yang terdaftar di sini. */
final class Icons
{
    /** Pilihan ikon kategori, beserta label untuk pembaca layar. */
    public const CATEGORY = [
        'category' => 'Umum',
        'local_cafe' => 'Kopi',
        'restaurant' => 'Makan',
        'shopping_cart' => 'Belanja harian',
        'shopping_bag' => 'Belanja',
        'directions_car' => 'Mobil',
        'two_wheeler' => 'Motor',
        'local_gas_station' => 'Bensin',
        'flight' => 'Liburan',
        'home' => 'Rumah',
        'receipt_long' => 'Tagihan',
        'wifi' => 'Internet',
        'smartphone' => 'Pulsa',
        'medical_services' => 'Kesehatan',
        'fitness_center' => 'Olahraga',
        'school' => 'Pendidikan',
        'child_care' => 'Anak',
        'pets' => 'Peliharaan',
        'stadia_controller' => 'Hiburan',
        'movie' => 'Film',
        'redeem' => 'Hadiah',
        'volunteer_activism' => 'Donasi',
        'savings' => 'Tabungan',
        'payments' => 'Gaji',
        'work' => 'Pekerjaan',
        'design_services' => 'Freelance',
        'storefront' => 'Usaha',
        'trending_up' => 'Investasi',
    ];

    private const INTERFACE = [
        'archive', 'arrow_downward', 'arrow_upward', 'check', 'chevron_left', 'chevron_right',
        'delete', 'download', 'edit', 'search', 'trending_down', 'unarchive',
    ];

    public static function stylesheetUrl(): string
    {
        $names = array_unique([...array_keys(self::CATEGORY), ...self::INTERFACE]);
        // Google Fonts mewajibkan urutan abjad.
        sort($names);

        return 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&icon_names='.implode(',', $names).'&display=block';
    }
}
