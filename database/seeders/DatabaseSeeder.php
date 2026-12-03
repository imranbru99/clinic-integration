<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicIntegrationRecord;
use App\Models\ClinicIntegrationParty;
use App\Models\ClinicIntegrationCash;
use App\Models\ClinicIntegrationCrew;
use App\Models\ClinicIntegrationSupply;
use App\Models\ClinicIntegrationDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Anchorandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9400000327',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-integration.test'],
            [
                'name' => 'Amina Sultana Anchorandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+94000003271',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-integration.test'],
            [
                'name' => 'Yusuf Hossain Anchorandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+94000003272',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Anchorandco',
            'legal_name' => 'Anchorandco Clinic Integration',
            'tagline' => 'Clinic Integration in Colombo',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sri Lanka',
            'city' => 'Colombo',
            'currency' => 'LKR',
            'address' => '427 Galle Road, Colombo, Sri Lanka',
            'timezone' => 'Asia/Colombo',
            'locale' => 'en_LK',
            'company_phone' => '+9400000327',
            'company_email' => 'hello@clinic-integration.test',
            'whatsapp' => '9400000327',
            'service_area' => 'Colombo, Sri Lanka',
            'tax_name' => 'VAT',
            'tax_rate' => '18',
            'invoice_prefix' => 'ANCH-0327',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicIntegrationRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Integration record 1 · Amina Sultana Anchorandco · Anchorandco'],
            [
                'chart_no' => 'Clinic Integration record 1 · Amina Sultana Anchorandco · Anchorandco',
                'clinician_name' => 'Amina Sultana Anchorandco',
                'fee_amount' => 1453.00,
                'priority_band' => 'low',
                'channel_name' => 'Amina Sultana Anchorandco',
                'balance_due' => 1453.00
            ]
        );
        ClinicIntegrationRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Integration record 2 · Yusuf Hossain Anchorandco · Anchorandco'],
            [
                'chart_no' => 'Clinic Integration record 2 · Yusuf Hossain Anchorandco · Anchorandco',
                'clinician_name' => 'Yusuf Hossain Anchorandco',
                'fee_amount' => 1477.00,
                'priority_band' => 'normal',
                'channel_name' => 'Yusuf Hossain Anchorandco',
                'balance_due' => 1477.00
            ]
        );
        ClinicIntegrationRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Integration record 3 · Noor Sultana Anchorandco · Anchorandco'],
            [
                'chart_no' => 'Clinic Integration record 3 · Noor Sultana Anchorandco · Anchorandco',
                'clinician_name' => 'Noor Sultana Anchorandco',
                'fee_amount' => 1501.00,
                'priority_band' => 'high',
                'channel_name' => 'Noor Sultana Anchorandco',
                'balance_due' => 1501.00
            ]
        );
        ClinicIntegrationRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Integration record 4 · Farid Hossain Anchorandco · Anchorandco'],
            [
                'chart_no' => 'Clinic Integration record 4 · Farid Hossain Anchorandco · Anchorandco',
                'clinician_name' => 'Farid Hossain Anchorandco',
                'fee_amount' => 1525.00,
                'priority_band' => 'urgent',
                'channel_name' => 'Farid Hossain Anchorandco',
                'balance_due' => 1525.00
            ]
        );
        ClinicIntegrationParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Integration party 1 · Hana Sultana Anchorandco · Anchorandco'],
            [
                'patient_name' => 'Clinic Integration party 1 · Hana Sultana Anchorandco · Anchorandco',
                'chart_no' => 'Colombo Chart 1',
                'visit_count' => 59,
                'next_visit' => '2026-12-04',
                'opened_on' => '2026-12-04',
                'window_end' => '2026-12-04 08:15:00'
            ]
        );
        ClinicIntegrationParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Integration party 2 · Imran Hossain Anchorandco · Anchorandco'],
            [
                'patient_name' => 'Clinic Integration party 2 · Imran Hossain Anchorandco · Anchorandco',
                'chart_no' => 'Colombo Chart 2',
                'visit_count' => 64,
                'next_visit' => '2026-12-05',
                'opened_on' => '2026-12-05',
                'window_end' => '2026-12-05 09:15:00'
            ]
        );
        ClinicIntegrationParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Integration party 3 · Sadia Sultana Anchorandco · Anchorandco'],
            [
                'patient_name' => 'Clinic Integration party 3 · Sadia Sultana Anchorandco · Anchorandco',
                'chart_no' => 'Colombo Chart 3',
                'visit_count' => 69,
                'next_visit' => '2026-12-06',
                'opened_on' => '2026-12-06',
                'window_end' => '2026-12-06 10:15:00'
            ]
        );
        ClinicIntegrationParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Integration party 4 · Rahim Hossain Anchorandco · Anchorandco'],
            [
                'patient_name' => 'Clinic Integration party 4 · Rahim Hossain Anchorandco · Anchorandco',
                'chart_no' => 'Colombo Chart 4',
                'visit_count' => 74,
                'next_visit' => '2026-12-07',
                'opened_on' => '2026-12-07',
                'window_end' => '2026-12-07 11:15:00'
            ]
        );
        ClinicIntegrationCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Integration cash 1 · Lamia Sultana Anchorandco · Anchorandco'],
            [
                'reference_code' => 'Clinic Integration cash 1 · Lamia Sultana Anchorandco · Anchorandco',
                'chase_on' => '2026-12-04',
                'approved_flag' => true,
                'money_note' => 'Clinic Integration cash 1 · Lamia Sultana Anchorandco · Anchorandco is a healthcare row for Anchorandco in Colombo, Sri Lanka. The amount on this row is 1475.00 LKR. It belongs on the Money · Anchorandco book and is not reused by another application.',
                'issued_on' => '2026-12-04',
                'net_amount' => 1475.00
            ]
        );
        ClinicIntegrationCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Integration cash 2 · Kabir Hossain Anchorandco · Anchorandco'],
            [
                'reference_code' => 'Clinic Integration cash 2 · Kabir Hossain Anchorandco · Anchorandco',
                'chase_on' => '2026-12-05',
                'approved_flag' => false,
                'money_note' => 'Clinic Integration cash 2 · Kabir Hossain Anchorandco · Anchorandco is a healthcare row for Anchorandco in Colombo, Sri Lanka. The amount on this row is 1499.00 LKR. It belongs on the Money · Anchorandco book and is not reused by another application.',
                'issued_on' => '2026-12-05',
                'net_amount' => 1499.00
            ]
        );
        ClinicIntegrationCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Integration cash 3 · Nusrat Sultana Anchorandco · Anchorandco'],
            [
                'reference_code' => 'Clinic Integration cash 3 · Nusrat Sultana Anchorandco · Anchorandco',
                'chase_on' => '2026-12-06',
                'approved_flag' => true,
                'money_note' => 'Clinic Integration cash 3 · Nusrat Sultana Anchorandco · Anchorandco is a healthcare row for Anchorandco in Colombo, Sri Lanka. The amount on this row is 1523.00 LKR. It belongs on the Money · Anchorandco book and is not reused by another application.',
                'issued_on' => '2026-12-06',
                'net_amount' => 1523.00
            ]
        );
        ClinicIntegrationCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Integration cash 4 · Tariq Hossain Anchorandco · Anchorandco'],
            [
                'reference_code' => 'Clinic Integration cash 4 · Tariq Hossain Anchorandco · Anchorandco',
                'chase_on' => '2026-12-07',
                'approved_flag' => false,
                'money_note' => 'Clinic Integration cash 4 · Tariq Hossain Anchorandco · Anchorandco is a healthcare row for Anchorandco in Colombo, Sri Lanka. The amount on this row is 1547.00 LKR. It belongs on the Money · Anchorandco book and is not reused by another application.',
                'issued_on' => '2026-12-07',
                'net_amount' => 1547.00
            ]
        );
        ClinicIntegrationCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Integration crew 1 · Amina Sultana Anchorandco · Anchorandco'],
            [
                'skill_name' => 'Clinic Integration crew 1 · Amina Sultana Anchorandco · Anchorandco',
                'review_on' => '2026-12-04',
                'overtime_ok' => true,
                'shift_name' => 'open',
                'hired_on' => '2026-12-04',
                'active_crew' => true
            ]
        );
        ClinicIntegrationCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Integration crew 2 · Yusuf Hossain Anchorandco · Anchorandco'],
            [
                'skill_name' => 'Clinic Integration crew 2 · Yusuf Hossain Anchorandco · Anchorandco',
                'review_on' => '2026-12-05',
                'overtime_ok' => false,
                'shift_name' => 'mid',
                'hired_on' => '2026-12-05',
                'active_crew' => false
            ]
        );
        ClinicIntegrationCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Integration crew 3 · Noor Sultana Anchorandco · Anchorandco'],
            [
                'skill_name' => 'Clinic Integration crew 3 · Noor Sultana Anchorandco · Anchorandco',
                'review_on' => '2026-12-06',
                'overtime_ok' => true,
                'shift_name' => 'close',
                'hired_on' => '2026-12-06',
                'active_crew' => true
            ]
        );
        ClinicIntegrationCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Integration crew 4 · Farid Hossain Anchorandco · Anchorandco'],
            [
                'skill_name' => 'Clinic Integration crew 4 · Farid Hossain Anchorandco · Anchorandco',
                'review_on' => '2026-12-07',
                'overtime_ok' => false,
                'shift_name' => 'night',
                'hired_on' => '2026-12-07',
                'active_crew' => false
            ]
        );
        ClinicIntegrationSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Integration supply 1 · Hana Sultana Anchorandco · Anchorandco'],
            [
                'sku_code' => 'Clinic Integration supply 1 · Hana Sultana Anchorandco · Anchorandco',
                'next_delivery' => '2026-12-04',
                'preferred' => true,
                'min_order' => 59,
                'quality_ok' => true,
                'warehouse_name' => 'Hana Sultana Anchorandco'
            ]
        );
        ClinicIntegrationSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Integration supply 2 · Imran Hossain Anchorandco · Anchorandco'],
            [
                'sku_code' => 'Clinic Integration supply 2 · Imran Hossain Anchorandco · Anchorandco',
                'next_delivery' => '2026-12-05',
                'preferred' => false,
                'min_order' => 64,
                'quality_ok' => false,
                'warehouse_name' => 'Imran Hossain Anchorandco'
            ]
        );
        ClinicIntegrationSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Integration supply 3 · Sadia Sultana Anchorandco · Anchorandco'],
            [
                'sku_code' => 'Clinic Integration supply 3 · Sadia Sultana Anchorandco · Anchorandco',
                'next_delivery' => '2026-12-06',
                'preferred' => true,
                'min_order' => 69,
                'quality_ok' => true,
                'warehouse_name' => 'Sadia Sultana Anchorandco'
            ]
        );
        ClinicIntegrationSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Integration supply 4 · Rahim Hossain Anchorandco · Anchorandco'],
            [
                'sku_code' => 'Clinic Integration supply 4 · Rahim Hossain Anchorandco · Anchorandco',
                'next_delivery' => '2026-12-07',
                'preferred' => false,
                'min_order' => 74,
                'quality_ok' => false,
                'warehouse_name' => 'Rahim Hossain Anchorandco'
            ]
        );
        ClinicIntegrationDiary::query()->updateOrCreate(
            ['next_step' => 'Clinic Integration diary 1 · Lamia Sultana Anchorandco · Anchorandco'],
            [
                'next_step' => 'Clinic Integration diary 1 · Lamia Sultana Anchorandco · Anchorandco',
                'happened_at' => '2026-12-04 08:15:00',
                'entry_body' => 'Clinic Integration diary 1 · Lamia Sultana Anchorandco · Anchorandco is a healthcare row for Anchorandco in Colombo, Sri Lanka. The amount on this row is 1508.00 LKR. It belongs on the Diary · Anchorandco book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 1508.00,
                'public_flag' => true
            ]
        );
        ClinicIntegrationDiary::query()->updateOrCreate(
            ['next_step' => 'Clinic Integration diary 2 · Kabir Hossain Anchorandco · Anchorandco'],
            [
                'next_step' => 'Clinic Integration diary 2 · Kabir Hossain Anchorandco · Anchorandco',
                'happened_at' => '2026-12-05 09:15:00',
                'entry_body' => 'Clinic Integration diary 2 · Kabir Hossain Anchorandco · Anchorandco is a healthcare row for Anchorandco in Colombo, Sri Lanka. The amount on this row is 1532.00 LKR. It belongs on the Diary · Anchorandco book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 1532.00,
                'public_flag' => false
            ]
        );
        ClinicIntegrationDiary::query()->updateOrCreate(
            ['next_step' => 'Clinic Integration diary 3 · Nusrat Sultana Anchorandco · Anchorandco'],
            [
                'next_step' => 'Clinic Integration diary 3 · Nusrat Sultana Anchorandco · Anchorandco',
                'happened_at' => '2026-12-06 10:15:00',
                'entry_body' => 'Clinic Integration diary 3 · Nusrat Sultana Anchorandco · Anchorandco is a healthcare row for Anchorandco in Colombo, Sri Lanka. The amount on this row is 1556.00 LKR. It belongs on the Diary · Anchorandco book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 1556.00,
                'public_flag' => true
            ]
        );
        ClinicIntegrationDiary::query()->updateOrCreate(
            ['next_step' => 'Clinic Integration diary 4 · Tariq Hossain Anchorandco · Anchorandco'],
            [
                'next_step' => 'Clinic Integration diary 4 · Tariq Hossain Anchorandco · Anchorandco',
                'happened_at' => '2026-12-07 11:15:00',
                'entry_body' => 'Clinic Integration diary 4 · Tariq Hossain Anchorandco · Anchorandco is a healthcare row for Anchorandco in Colombo, Sri Lanka. The amount on this row is 1580.00 LKR. It belongs on the Diary · Anchorandco book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 1580.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-integration-open'],
            [
                'title' => 'How Anchorandco opens Clinic Integration',
                'excerpt' => 'Anchorandco\'s Clinic Integration is the healthcare record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Anchorandco in Colombo runs Clinic Integration from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-integration-monday'],
            [
                'title' => 'Clinic Integration Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Integration, then Money · Anchorandco, then Diary · Anchorandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
