<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\Avatar;
use App\Support\SchoolSettings;
use Illuminate\Database\Seeder;

class SchoolSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $logo = Avatar::make('SHAFIESTA', 3, 512);

        $defaults = [
            'general' => [
                'school_name' => 'SHAFIESTA International School',
                'address' => '12 Knowledge Avenue, Dhanmondi, Dhaka 1209',
                'phone' => '+880 1711-000000',
                'email' => 'info@shafiesta.edu',
                'website' => 'www.shafiesta.edu',
                'principal_name' => 'Prof. Dr. Nusrat Jahan',
                'established_year' => '2010',
                'motto' => 'Knowledge · Discipline · Excellence',
                'signature_name' => 'Prof. Dr. Nusrat Jahan',
            ],
            'branding' => [
                'school_logo' => $logo,
                'date_format' => 'd/m/Y',
            ],
            'invoice' => [
                'currency' => '৳',
                'currency_code' => 'BDT',
                'invoice_footer' => 'Thank you for your payment. This is a system-generated invoice from the school accounts office. Please keep this receipt for your records.',
            ],
            'academic' => [
                'attendance_threshold' => '75',
            ],
        ];

        foreach ($defaults as $group => $pairs) {
            foreach ($pairs as $key => $value) {
                Setting::updateOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
            }
        }

        SchoolSettings::flush();

        $this->command?->info('✔ School settings & logo seeded');
    }
}
