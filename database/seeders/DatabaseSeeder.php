<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SupplierManagerClinicRecord;
use App\Models\SupplierManagerClinicParty;
use App\Models\SupplierManagerClinicCash;
use App\Models\SupplierManagerClinicCrew;
use App\Models\SupplierManagerClinicSupply;
use App\Models\SupplierManagerClinicDiary;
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
                'name' => 'Atlasandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000305',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@supplier-manager-clinic.test'],
            [
                'name' => 'Amara Osei Atlasandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000003051',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@supplier-manager-clinic.test'],
            [
                'name' => 'Chika Boateng Atlasandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000003052',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Atlasandco',
            'legal_name' => 'Atlasandco Supplier Manager Clinic',
            'tagline' => 'Supplier Manager Clinic in Casablanca',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '405 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000305',
            'company_email' => 'hello@supplier-manager-clinic.test',
            'whatsapp' => '21200000305',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'ATLA-0305',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SupplierManagerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Supplier Manager Clinic record 1 · Amara Osei Atlasandco · Atlasandco'],
            [
                'chart_no' => 'Supplier Manager Clinic record 1 · Amara Osei Atlasandco · Atlasandco',
                'clinician_name' => 'Amara Osei Atlasandco',
                'fee_amount' => 1035.00,
                'owner_name' => 'Amara Osei Atlasandco',
                'priority_band' => 'low',
                'approved_flag' => true
            ]
        );
        SupplierManagerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Supplier Manager Clinic record 2 · Chika Boateng Atlasandco · Atlasandco'],
            [
                'chart_no' => 'Supplier Manager Clinic record 2 · Chika Boateng Atlasandco · Atlasandco',
                'clinician_name' => 'Chika Boateng Atlasandco',
                'fee_amount' => 1059.00,
                'owner_name' => 'Chika Boateng Atlasandco',
                'priority_band' => 'normal',
                'approved_flag' => false
            ]
        );
        SupplierManagerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Supplier Manager Clinic record 3 · Kwame Osei Atlasandco · Atlasandco'],
            [
                'chart_no' => 'Supplier Manager Clinic record 3 · Kwame Osei Atlasandco · Atlasandco',
                'clinician_name' => 'Kwame Osei Atlasandco',
                'fee_amount' => 1083.00,
                'owner_name' => 'Kwame Osei Atlasandco',
                'priority_band' => 'high',
                'approved_flag' => true
            ]
        );
        SupplierManagerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Supplier Manager Clinic record 4 · Amina Boateng Atlasandco · Atlasandco'],
            [
                'chart_no' => 'Supplier Manager Clinic record 4 · Amina Boateng Atlasandco · Atlasandco',
                'clinician_name' => 'Amina Boateng Atlasandco',
                'fee_amount' => 1107.00,
                'owner_name' => 'Amina Boateng Atlasandco',
                'priority_band' => 'urgent',
                'approved_flag' => false
            ]
        );
        SupplierManagerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Supplier Manager Clinic party 1 · Jelani Osei Atlasandco · Atlasandco'],
            [
                'patient_name' => 'Supplier Manager Clinic party 1 · Jelani Osei Atlasandco · Atlasandco',
                'chart_no' => 'Casablanca Chart 1',
                'visit_count' => 37,
                'balance_due' => 1046.00,
                'priority_band' => 'low',
                'external_ref' => 'Casablanca External reference 1'
            ]
        );
        SupplierManagerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Supplier Manager Clinic party 2 · Zuri Boateng Atlasandco · Atlasandco'],
            [
                'patient_name' => 'Supplier Manager Clinic party 2 · Zuri Boateng Atlasandco · Atlasandco',
                'chart_no' => 'Casablanca Chart 2',
                'visit_count' => 42,
                'balance_due' => 1070.00,
                'priority_band' => 'normal',
                'external_ref' => 'Casablanca External reference 2'
            ]
        );
        SupplierManagerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Supplier Manager Clinic party 3 · Kofi Osei Atlasandco · Atlasandco'],
            [
                'patient_name' => 'Supplier Manager Clinic party 3 · Kofi Osei Atlasandco · Atlasandco',
                'chart_no' => 'Casablanca Chart 3',
                'visit_count' => 47,
                'balance_due' => 1094.00,
                'priority_band' => 'high',
                'external_ref' => 'Casablanca External reference 3'
            ]
        );
        SupplierManagerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Supplier Manager Clinic party 4 · Ayo Boateng Atlasandco · Atlasandco'],
            [
                'patient_name' => 'Supplier Manager Clinic party 4 · Ayo Boateng Atlasandco · Atlasandco',
                'chart_no' => 'Casablanca Chart 4',
                'visit_count' => 52,
                'balance_due' => 1118.00,
                'priority_band' => 'urgent',
                'external_ref' => 'Casablanca External reference 4'
            ]
        );
        SupplierManagerClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Supplier Manager Clinic cash 1 · Imani Osei Atlasandco · Atlasandco'],
            [
                'reference_code' => 'Supplier Manager Clinic cash 1 · Imani Osei Atlasandco · Atlasandco',
                'chase_on' => '2026-12-09',
                'receipt_sent' => true,
                'issued_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'money_state' => 'draft'
            ]
        );
        SupplierManagerClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Supplier Manager Clinic cash 2 · Thabo Boateng Atlasandco · Atlasandco'],
            [
                'reference_code' => 'Supplier Manager Clinic cash 2 · Thabo Boateng Atlasandco · Atlasandco',
                'chase_on' => '2026-12-10',
                'receipt_sent' => false,
                'issued_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'money_state' => 'sent'
            ]
        );
        SupplierManagerClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Supplier Manager Clinic cash 3 · Nia Osei Atlasandco · Atlasandco'],
            [
                'reference_code' => 'Supplier Manager Clinic cash 3 · Nia Osei Atlasandco · Atlasandco',
                'chase_on' => '2026-12-11',
                'receipt_sent' => true,
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'money_state' => 'partial'
            ]
        );
        SupplierManagerClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Supplier Manager Clinic cash 4 · Sefu Boateng Atlasandco · Atlasandco'],
            [
                'reference_code' => 'Supplier Manager Clinic cash 4 · Sefu Boateng Atlasandco · Atlasandco',
                'chase_on' => '2026-12-12',
                'receipt_sent' => false,
                'issued_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'money_state' => 'paid'
            ]
        );
        SupplierManagerClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Clinic crew 1 · Amara Osei Atlasandco · Atlasandco'],
            [
                'phone_no' => 'Supplier Manager Clinic crew 1 · Amara Osei Atlasandco · Atlasandco',
                'hired_on' => '2026-12-09',
                'active_crew' => true,
                'crew_note' => 'Supplier Manager Clinic crew 1 · Amara Osei Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1068.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Amara Osei Atlasandco',
                'shift_name' => 'open'
            ]
        );
        SupplierManagerClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Clinic crew 2 · Chika Boateng Atlasandco · Atlasandco'],
            [
                'phone_no' => 'Supplier Manager Clinic crew 2 · Chika Boateng Atlasandco · Atlasandco',
                'hired_on' => '2026-12-10',
                'active_crew' => false,
                'crew_note' => 'Supplier Manager Clinic crew 2 · Chika Boateng Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1092.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Chika Boateng Atlasandco',
                'shift_name' => 'mid'
            ]
        );
        SupplierManagerClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Clinic crew 3 · Kwame Osei Atlasandco · Atlasandco'],
            [
                'phone_no' => 'Supplier Manager Clinic crew 3 · Kwame Osei Atlasandco · Atlasandco',
                'hired_on' => '2026-12-11',
                'active_crew' => true,
                'crew_note' => 'Supplier Manager Clinic crew 3 · Kwame Osei Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1116.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Kwame Osei Atlasandco',
                'shift_name' => 'close'
            ]
        );
        SupplierManagerClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Clinic crew 4 · Amina Boateng Atlasandco · Atlasandco'],
            [
                'phone_no' => 'Supplier Manager Clinic crew 4 · Amina Boateng Atlasandco · Atlasandco',
                'hired_on' => '2026-12-12',
                'active_crew' => false,
                'crew_note' => 'Supplier Manager Clinic crew 4 · Amina Boateng Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1140.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Amina Boateng Atlasandco',
                'shift_name' => 'night'
            ]
        );
        SupplierManagerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Supplier Manager Clinic supply 1 · Jelani Osei Atlasandco · Atlasandco'],
            [
                'sku_code' => 'Supplier Manager Clinic supply 1 · Jelani Osei Atlasandco · Atlasandco',
                'last_cost' => 1079.00,
                'next_delivery' => '2026-12-09',
                'contract_until' => '2026-12-09',
                'supply_note' => 'Supplier Manager Clinic supply 1 · Jelani Osei Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1079.00 MAD. It belongs on the Suppliers · Supplier Manager Clinic book and is not reused by another application.',
                'currency_code' => 'Casablanca Currency 1'
            ]
        );
        SupplierManagerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Supplier Manager Clinic supply 2 · Zuri Boateng Atlasandco · Atlasandco'],
            [
                'sku_code' => 'Supplier Manager Clinic supply 2 · Zuri Boateng Atlasandco · Atlasandco',
                'last_cost' => 1103.00,
                'next_delivery' => '2026-12-10',
                'contract_until' => '2026-12-10',
                'supply_note' => 'Supplier Manager Clinic supply 2 · Zuri Boateng Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1103.00 MAD. It belongs on the Suppliers · Supplier Manager Clinic book and is not reused by another application.',
                'currency_code' => 'Casablanca Currency 2'
            ]
        );
        SupplierManagerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Supplier Manager Clinic supply 3 · Kofi Osei Atlasandco · Atlasandco'],
            [
                'sku_code' => 'Supplier Manager Clinic supply 3 · Kofi Osei Atlasandco · Atlasandco',
                'last_cost' => 1127.00,
                'next_delivery' => '2026-12-11',
                'contract_until' => '2026-12-11',
                'supply_note' => 'Supplier Manager Clinic supply 3 · Kofi Osei Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1127.00 MAD. It belongs on the Suppliers · Supplier Manager Clinic book and is not reused by another application.',
                'currency_code' => 'Casablanca Currency 3'
            ]
        );
        SupplierManagerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Supplier Manager Clinic supply 4 · Ayo Boateng Atlasandco · Atlasandco'],
            [
                'sku_code' => 'Supplier Manager Clinic supply 4 · Ayo Boateng Atlasandco · Atlasandco',
                'last_cost' => 1151.00,
                'next_delivery' => '2026-12-12',
                'contract_until' => '2026-12-12',
                'supply_note' => 'Supplier Manager Clinic supply 4 · Ayo Boateng Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1151.00 MAD. It belongs on the Suppliers · Supplier Manager Clinic book and is not reused by another application.',
                'currency_code' => 'Casablanca Currency 4'
            ]
        );
        SupplierManagerClinicDiary::query()->updateOrCreate(
            ['location_name' => 'Supplier Manager Clinic diary 1 · Imani Osei Atlasandco · Atlasandco'],
            [
                'location_name' => 'Supplier Manager Clinic diary 1 · Imani Osei Atlasandco · Atlasandco',
                'attachment_ref' => 'Casablanca File reference 1',
                'cost_impact' => 1090.00,
                'next_step' => 'Casablanca Next step 1',
                'diary_note' => 'Supplier Manager Clinic diary 1 · Imani Osei Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1090.00 MAD. It belongs on the Diary · Atlasandco book and is not reused by another application.',
                'happened_at' => '2026-12-09 08:15:00'
            ]
        );
        SupplierManagerClinicDiary::query()->updateOrCreate(
            ['location_name' => 'Supplier Manager Clinic diary 2 · Thabo Boateng Atlasandco · Atlasandco'],
            [
                'location_name' => 'Supplier Manager Clinic diary 2 · Thabo Boateng Atlasandco · Atlasandco',
                'attachment_ref' => 'Casablanca File reference 2',
                'cost_impact' => 1114.00,
                'next_step' => 'Casablanca Next step 2',
                'diary_note' => 'Supplier Manager Clinic diary 2 · Thabo Boateng Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1114.00 MAD. It belongs on the Diary · Atlasandco book and is not reused by another application.',
                'happened_at' => '2026-12-10 09:15:00'
            ]
        );
        SupplierManagerClinicDiary::query()->updateOrCreate(
            ['location_name' => 'Supplier Manager Clinic diary 3 · Nia Osei Atlasandco · Atlasandco'],
            [
                'location_name' => 'Supplier Manager Clinic diary 3 · Nia Osei Atlasandco · Atlasandco',
                'attachment_ref' => 'Casablanca File reference 3',
                'cost_impact' => 1138.00,
                'next_step' => 'Casablanca Next step 3',
                'diary_note' => 'Supplier Manager Clinic diary 3 · Nia Osei Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1138.00 MAD. It belongs on the Diary · Atlasandco book and is not reused by another application.',
                'happened_at' => '2026-12-11 10:15:00'
            ]
        );
        SupplierManagerClinicDiary::query()->updateOrCreate(
            ['location_name' => 'Supplier Manager Clinic diary 4 · Sefu Boateng Atlasandco · Atlasandco'],
            [
                'location_name' => 'Supplier Manager Clinic diary 4 · Sefu Boateng Atlasandco · Atlasandco',
                'attachment_ref' => 'Casablanca File reference 4',
                'cost_impact' => 1162.00,
                'next_step' => 'Casablanca Next step 4',
                'diary_note' => 'Supplier Manager Clinic diary 4 · Sefu Boateng Atlasandco · Atlasandco is a healthcare row for Atlasandco in Casablanca, Morocco. The amount on this row is 1162.00 MAD. It belongs on the Diary · Atlasandco book and is not reused by another application.',
                'happened_at' => '2026-12-12 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'supplier-manager-clinic-open'],
            [
                'title' => 'How Atlasandco opens Supplier Manager Clinic',
                'excerpt' => 'Supplier Manager Clinic is the operating desk Atlasandco uses in Casablanca for healthcare work: customers, stock, money, and the people on the clinic.',
                'body' => 'Atlasandco in Casablanca runs Supplier Manager Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'supplier-manager-clinic-monday'],
            [
                'title' => 'Supplier Manager Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Supplier Manager Clinic, then Money · Atlasandco, then Diary · Atlasandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
