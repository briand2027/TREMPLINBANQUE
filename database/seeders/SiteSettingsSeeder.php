<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'bank_name', 'value' => 'Tremplin Banque', 'type' => 'text', 'group' => 'identity', 'is_public' => true],
            ['key' => 'slogan', 'value' => 'L’élan de vos projets', 'type' => 'text', 'group' => 'identity', 'is_public' => true],
            ['key' => 'contact_email', 'value' => 'contact@tremplinbanque.test', 'type' => 'email', 'group' => 'contact', 'is_public' => true],
            ['key' => 'contact_phone', 'value' => '', 'type' => 'text', 'group' => 'contact', 'is_public' => true],
            ['key' => 'address', 'value' => 'Avenue du Projet, Cotonou', 'type' => 'textarea', 'group' => 'contact', 'is_public' => true],
            ['key' => 'opening_hours', 'value' => 'Lundi au vendredi, 8 h à 17 h', 'type' => 'text', 'group' => 'contact', 'is_public' => true],
            ['key' => 'fiction_notice', 'value' => 'Prototype pédagogique. Aucun service bancaire réel. N’utilisez pas de données personnelles réelles.', 'type' => 'textarea', 'group' => 'legal', 'is_public' => true],
            ['key' => 'social_links', 'value' => '{}', 'type' => 'json', 'group' => 'social', 'is_public' => true],
        ];

        foreach ($settings as $setting) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $setting['key']],
                [...$setting, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
