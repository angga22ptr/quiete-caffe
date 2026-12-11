<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(
            ['id' => 1],
            [
                'store_name' => 'Quiete Caffe',
                'tagline' => 'Find Your Peace in Every Sip.',
                'address' => null,
                'phone' => null,
                'email' => null,
                'logo' => null,
                'receipt_footer' =>
                    'Terima kasih telah berkunjung ke Quiete Caffe. '
                    . 'Sampai jumpa kembali!',
            ]
        );
    }
}