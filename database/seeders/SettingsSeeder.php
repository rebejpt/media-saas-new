<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'max_upload_size', 'value' => '2147483648', 'type' => 'integer', 'group' => 'uploads', 'is_public' => true],
            ['key' => 'allowed_mime_types', 'value' => '["image/jpeg","image/png","video/mp4","application/pdf"]', 'type' => 'json', 'group' => 'uploads', 'is_public' => true],
            ['key' => 'max_projects_free', 'value' => '3', 'type' => 'integer', 'group' => 'plans', 'is_public' => true],
            ['key' => 'max_storage_free', 'value' => '10737418240', 'type' => 'integer', 'group' => 'plans', 'is_public' => true],
            ['key' => 'monthly_price_pro', 'value' => '5000', 'type' => 'integer', 'group' => 'pricing', 'is_public' => true],
            ['key' => 'yearly_price_pro', 'value' => '30000', 'type' => 'integer', 'group' => 'pricing', 'is_public' => true],
            ['key' => 'backup_enabled', 'value' => 'true', 'type' => 'boolean', 'group' => 'backup', 'is_public' => false],
            ['key' => 'maintenance_mode', 'value' => 'false', 'type' => 'boolean', 'group' => 'system', 'is_public' => false],
        ];
        
        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}