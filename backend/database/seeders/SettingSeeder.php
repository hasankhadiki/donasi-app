<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name', 'value' => 'Donasi Indonesia', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'Platform donasi online terpercaya', 'type' => 'textarea', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Berbagi Kebaikan, Menyebarkan Berkah', 'type' => 'text', 'group' => 'general'],
            
            // Contact
            ['key' => 'contact_email', 'value' => 'info@donasi.com', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+62 812 3456 7890', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_whatsapp', 'value' => '+62 812 3456 7890', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_address', 'value' => 'Jl. Kebajikan No. 123, Jakarta, Indonesia', 'type' => 'textarea', 'group' => 'contact'],
            
            // Bank
            ['key' => 'bank_name_1', 'value' => 'BCA', 'type' => 'text', 'group' => 'bank'],
            ['key' => 'bank_account_number_1', 'value' => '1234567890', 'type' => 'text', 'group' => 'bank'],
            ['key' => 'bank_account_name_1', 'value' => 'Yayasan Donasi Indonesia', 'type' => 'text', 'group' => 'bank'],
            // bank 2
            ['key' => 'bank_name_2', 'value' => 'Mandiri', 'type' => 'text', 'group' => 'bank'],
            ['key' => 'bank_account_number_2', 'value' => '0987654321', 'type' => 'text', 'group' => 'bank'],
            ['key' => 'bank_account_name_2', 'value' => 'Yayasan Donasi Indonesia', 'type' => 'text', 'group' => 'bank'],
            // bank 3
            ['key' => 'bank_name_3', 'value' => 'BNI', 'type' => 'text', 'group' => 'bank'],
            ['key' => 'bank_account_number_3', 'value' => '1122334455', 'type' => 'text', 'group' => 'bank'],
            ['key' => 'bank_account_name_3', 'value' => 'Yayasan Donasi Indonesia', 'type' => 'text', 'group' => 'bank'],

            // sosial media
            ['key' => 'social_facebook', 'value' => 'https://www.facebook.com/donasiindonesia', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_twitter', 'value' => 'https://www.twitter.com/donasiindonesia', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://www.instagram.com/donasiindonesia', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_youtube', 'value' => 'https://www.youtube.com/donasiindonesia', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_tiktok', 'value' => 'https://www.tiktok.com/@donasiindonesia', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_linkedin', 'value' => 'https://www.linkedin.com/company/donasiindonesia', 'type' => 'text', 'group' => 'social'],
            
            // setting midtrans and fee
            ['key' => 'midtrans_server_key', 'value' => 'SB-Mid-server-8KUf9pF4dM3f0yv1', 'type' => 'text', 'group' => 'midtrans'],
            ['key' => 'midtrans_client_key', 'value' => 'SB-Mid-client-8KUf9pF4dM3f0yv1', 'type' => 'text', 'group' => 'midtrans'],
            ['key' => 'midtrans_is_production', 'value' => 'false', 'type' => 'boolean', 'group' => 'midtrans'],
            ['key' => 'midtrans_is_enabled', 'value' => 'false', 'type' => 'boolean', 'group' => 'midtrans'],
            ['key' => 'donation_fee_type', 'value' => 'percent', 'type' => 'select', 'options' => json_encode(['percent' => 'Persentase (%)', 'flat' => 'Nominal (Rp)']), 'group' => 'fee'],
            ['key' => 'donation_fee', 'value' => 5, 'type' => 'number', 'group' => 'fee'],

            // mail config
            ['key' => 'mail_mailer', 'value' => 'smtp', 'type' => 'text', 'group' => 'mail'],
            ['key' => 'mail_host', 'value' => 'smtp.mailtrap.io', 'type' => 'text', 'group' => 'mail'],
            ['key' => 'mail_port', 'value' => 2525, 'type' => 'number', 'group' => 'mail'],
            ['key' => 'mail_username', 'value' => null, 'type' => 'text', 'group' => 'mail'],
            ['key' => 'mail_password', 'value' => null, 'type' => 'text', 'group' => 'mail'],
            ['key' => 'mail_encryption', 'value' => null, 'type' => 'text', 'group' => 'mail'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                    'group' => $setting['group']
                ]
            );
        }
    }
}