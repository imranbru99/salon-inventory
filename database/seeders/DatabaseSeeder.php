<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalonInventoryRecord;
use App\Models\SalonInventoryParty;
use App\Models\SalonInventoryCash;
use App\Models\SalonInventoryCrew;
use App\Models\SalonInventorySupply;
use App\Models\SalonInventoryDiary;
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
                'name' => 'Ivoryfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6200000685',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@salon-inventory.test'],
            [
                'name' => 'Hana Tan Ivoryfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+62000006851',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@salon-inventory.test'],
            [
                'name' => 'Kenji Pham Ivoryfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+62000006852',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ivoryfield',
            'legal_name' => 'Ivoryfield Salon Inventory',
            'tagline' => 'Salon Inventory in Jakarta',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Indonesia',
            'city' => 'Jakarta',
            'currency' => 'IDR',
            'address' => '785 Jalan Sudirman, Jakarta, Indonesia',
            'timezone' => 'Asia/Jakarta',
            'locale' => 'id_ID',
            'company_phone' => '+6200000685',
            'company_email' => 'hello@salon-inventory.test',
            'whatsapp' => '6200000685',
            'service_area' => 'Jakarta, Indonesia',
            'tax_name' => 'PPN',
            'tax_rate' => '11',
            'invoice_prefix' => 'IVOR-0685',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SalonInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Salon Inventory record 1 · Hana Tan Ivoryfield · Ivoryfield'],
            [
                'sku_code' => 'Salon Inventory record 1 · Hana Tan Ivoryfield · Ivoryfield',
                'bin_code' => 'Jakarta Bin 1',
                'unit_cost' => 3455.00,
                'expiry_on' => '2026-12-11',
                'service_price' => 3455.00,
                'sequence_no' => 57
            ]
        );
        SalonInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Salon Inventory record 2 · Kenji Pham Ivoryfield · Ivoryfield'],
            [
                'sku_code' => 'Salon Inventory record 2 · Kenji Pham Ivoryfield · Ivoryfield',
                'bin_code' => 'Jakarta Bin 2',
                'unit_cost' => 3479.00,
                'expiry_on' => '2026-12-12',
                'service_price' => 3479.00,
                'sequence_no' => 62
            ]
        );
        SalonInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Salon Inventory record 3 · Mei Tan Ivoryfield · Ivoryfield'],
            [
                'sku_code' => 'Salon Inventory record 3 · Mei Tan Ivoryfield · Ivoryfield',
                'bin_code' => 'Jakarta Bin 3',
                'unit_cost' => 3503.00,
                'expiry_on' => '2026-12-13',
                'service_price' => 3503.00,
                'sequence_no' => 67
            ]
        );
        SalonInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Salon Inventory record 4 · Sora Pham Ivoryfield · Ivoryfield'],
            [
                'sku_code' => 'Salon Inventory record 4 · Sora Pham Ivoryfield · Ivoryfield',
                'bin_code' => 'Jakarta Bin 4',
                'unit_cost' => 3527.00,
                'expiry_on' => '2026-12-14',
                'service_price' => 3527.00,
                'sequence_no' => 72
            ]
        );
        SalonInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Salon Inventory party 1 · Minh Tan Ivoryfield · Ivoryfield'],
            [
                'account_name' => 'Salon Inventory party 1 · Minh Tan Ivoryfield · Ivoryfield',
                'contact_name' => 'Minh Tan Ivoryfield',
                'owner_name' => 'Minh Tan Ivoryfield',
                'handler_name' => 'Minh Tan Ivoryfield',
                'approved_flag' => true,
                'sequence_no' => 57
            ]
        );
        SalonInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Salon Inventory party 2 · Aya Pham Ivoryfield · Ivoryfield'],
            [
                'account_name' => 'Salon Inventory party 2 · Aya Pham Ivoryfield · Ivoryfield',
                'contact_name' => 'Aya Pham Ivoryfield',
                'owner_name' => 'Aya Pham Ivoryfield',
                'handler_name' => 'Aya Pham Ivoryfield',
                'approved_flag' => false,
                'sequence_no' => 62
            ]
        );
        SalonInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Salon Inventory party 3 · Wei Tan Ivoryfield · Ivoryfield'],
            [
                'account_name' => 'Salon Inventory party 3 · Wei Tan Ivoryfield · Ivoryfield',
                'contact_name' => 'Wei Tan Ivoryfield',
                'owner_name' => 'Wei Tan Ivoryfield',
                'handler_name' => 'Wei Tan Ivoryfield',
                'approved_flag' => true,
                'sequence_no' => 67
            ]
        );
        SalonInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Salon Inventory party 4 · Haruto Pham Ivoryfield · Ivoryfield'],
            [
                'account_name' => 'Salon Inventory party 4 · Haruto Pham Ivoryfield · Ivoryfield',
                'contact_name' => 'Haruto Pham Ivoryfield',
                'owner_name' => 'Haruto Pham Ivoryfield',
                'handler_name' => 'Haruto Pham Ivoryfield',
                'approved_flag' => false,
                'sequence_no' => 72
            ]
        );
        SalonInventoryCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Inventory cash 1 · Linh Tan Ivoryfield · Ivoryfield'],
            [
                'payer_name' => 'Salon Inventory cash 1 · Linh Tan Ivoryfield · Ivoryfield',
                'due_on' => '2026-12-11',
                'net_amount' => 3477.00,
                'late_fee' => 3477.00,
                'approved_flag' => true,
                'money_note' => 'Salon Inventory cash 1 · Linh Tan Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3477.00 IDR. It belongs on the Money · Ivoryfield book and is not reused by another application.'
            ]
        );
        SalonInventoryCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Inventory cash 2 · Jiwoo Pham Ivoryfield · Ivoryfield'],
            [
                'payer_name' => 'Salon Inventory cash 2 · Jiwoo Pham Ivoryfield · Ivoryfield',
                'due_on' => '2026-12-12',
                'net_amount' => 3501.00,
                'late_fee' => 3501.00,
                'approved_flag' => false,
                'money_note' => 'Salon Inventory cash 2 · Jiwoo Pham Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3501.00 IDR. It belongs on the Money · Ivoryfield book and is not reused by another application.'
            ]
        );
        SalonInventoryCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Inventory cash 3 · An Tan Ivoryfield · Ivoryfield'],
            [
                'payer_name' => 'Salon Inventory cash 3 · An Tan Ivoryfield · Ivoryfield',
                'due_on' => '2026-12-13',
                'net_amount' => 3525.00,
                'late_fee' => 3525.00,
                'approved_flag' => true,
                'money_note' => 'Salon Inventory cash 3 · An Tan Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3525.00 IDR. It belongs on the Money · Ivoryfield book and is not reused by another application.'
            ]
        );
        SalonInventoryCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Inventory cash 4 · Riku Pham Ivoryfield · Ivoryfield'],
            [
                'payer_name' => 'Salon Inventory cash 4 · Riku Pham Ivoryfield · Ivoryfield',
                'due_on' => '2026-12-14',
                'net_amount' => 3549.00,
                'late_fee' => 3549.00,
                'approved_flag' => false,
                'money_note' => 'Salon Inventory cash 4 · Riku Pham Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3549.00 IDR. It belongs on the Money · Ivoryfield book and is not reused by another application.'
            ]
        );
        SalonInventoryCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Inventory crew 1 · Hana Tan Ivoryfield · Ivoryfield'],
            [
                'role_title' => 'Salon Inventory crew 1 · Hana Tan Ivoryfield · Ivoryfield',
                'hourly_rate' => 3488.00,
                'hours_week' => 57,
                'active_crew' => true,
                'skill_name' => 'Hana Tan Ivoryfield',
                'crew_note' => 'Salon Inventory crew 1 · Hana Tan Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3488.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.'
            ]
        );
        SalonInventoryCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Inventory crew 2 · Kenji Pham Ivoryfield · Ivoryfield'],
            [
                'role_title' => 'Salon Inventory crew 2 · Kenji Pham Ivoryfield · Ivoryfield',
                'hourly_rate' => 3512.00,
                'hours_week' => 62,
                'active_crew' => false,
                'skill_name' => 'Kenji Pham Ivoryfield',
                'crew_note' => 'Salon Inventory crew 2 · Kenji Pham Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3512.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.'
            ]
        );
        SalonInventoryCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Inventory crew 3 · Mei Tan Ivoryfield · Ivoryfield'],
            [
                'role_title' => 'Salon Inventory crew 3 · Mei Tan Ivoryfield · Ivoryfield',
                'hourly_rate' => 3536.00,
                'hours_week' => 67,
                'active_crew' => true,
                'skill_name' => 'Mei Tan Ivoryfield',
                'crew_note' => 'Salon Inventory crew 3 · Mei Tan Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3536.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.'
            ]
        );
        SalonInventoryCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Inventory crew 4 · Sora Pham Ivoryfield · Ivoryfield'],
            [
                'role_title' => 'Salon Inventory crew 4 · Sora Pham Ivoryfield · Ivoryfield',
                'hourly_rate' => 3560.00,
                'hours_week' => 72,
                'active_crew' => false,
                'skill_name' => 'Sora Pham Ivoryfield',
                'crew_note' => 'Salon Inventory crew 4 · Sora Pham Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3560.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.'
            ]
        );
        SalonInventorySupply::query()->updateOrCreate(
            ['item_name' => 'Salon Inventory supply 1 · Minh Tan Ivoryfield · Ivoryfield'],
            [
                'item_name' => 'Salon Inventory supply 1 · Minh Tan Ivoryfield · Ivoryfield',
                'pack_qty' => 57,
                'contact_name' => 'Minh Tan Ivoryfield',
                'min_order' => 57,
                'contract_until' => '2026-12-11',
                'warehouse_name' => 'Minh Tan Ivoryfield'
            ]
        );
        SalonInventorySupply::query()->updateOrCreate(
            ['item_name' => 'Salon Inventory supply 2 · Aya Pham Ivoryfield · Ivoryfield'],
            [
                'item_name' => 'Salon Inventory supply 2 · Aya Pham Ivoryfield · Ivoryfield',
                'pack_qty' => 62,
                'contact_name' => 'Aya Pham Ivoryfield',
                'min_order' => 62,
                'contract_until' => '2026-12-12',
                'warehouse_name' => 'Aya Pham Ivoryfield'
            ]
        );
        SalonInventorySupply::query()->updateOrCreate(
            ['item_name' => 'Salon Inventory supply 3 · Wei Tan Ivoryfield · Ivoryfield'],
            [
                'item_name' => 'Salon Inventory supply 3 · Wei Tan Ivoryfield · Ivoryfield',
                'pack_qty' => 67,
                'contact_name' => 'Wei Tan Ivoryfield',
                'min_order' => 67,
                'contract_until' => '2026-12-13',
                'warehouse_name' => 'Wei Tan Ivoryfield'
            ]
        );
        SalonInventorySupply::query()->updateOrCreate(
            ['item_name' => 'Salon Inventory supply 4 · Haruto Pham Ivoryfield · Ivoryfield'],
            [
                'item_name' => 'Salon Inventory supply 4 · Haruto Pham Ivoryfield · Ivoryfield',
                'pack_qty' => 72,
                'contact_name' => 'Haruto Pham Ivoryfield',
                'min_order' => 72,
                'contract_until' => '2026-12-14',
                'warehouse_name' => 'Haruto Pham Ivoryfield'
            ]
        );
        SalonInventoryDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Inventory diary 1 · Linh Tan Ivoryfield · Ivoryfield'],
            [
                'location_name' => 'Salon Inventory diary 1 · Linh Tan Ivoryfield · Ivoryfield',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'Salon Inventory diary 1 · Linh Tan Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3510.00 IDR. It belongs on the Diary · Ivoryfield book and is not reused by another application.',
                'public_flag' => true,
                'diary_note' => 'Salon Inventory diary 1 · Linh Tan Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3510.00 IDR. It belongs on the Diary · Ivoryfield book and is not reused by another application.',
                'happened_on' => '2026-12-11'
            ]
        );
        SalonInventoryDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Inventory diary 2 · Jiwoo Pham Ivoryfield · Ivoryfield'],
            [
                'location_name' => 'Salon Inventory diary 2 · Jiwoo Pham Ivoryfield · Ivoryfield',
                'follow_up_on' => '2026-12-12',
                'entry_body' => 'Salon Inventory diary 2 · Jiwoo Pham Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3534.00 IDR. It belongs on the Diary · Ivoryfield book and is not reused by another application.',
                'public_flag' => false,
                'diary_note' => 'Salon Inventory diary 2 · Jiwoo Pham Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3534.00 IDR. It belongs on the Diary · Ivoryfield book and is not reused by another application.',
                'happened_on' => '2026-12-12'
            ]
        );
        SalonInventoryDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Inventory diary 3 · An Tan Ivoryfield · Ivoryfield'],
            [
                'location_name' => 'Salon Inventory diary 3 · An Tan Ivoryfield · Ivoryfield',
                'follow_up_on' => '2026-12-13',
                'entry_body' => 'Salon Inventory diary 3 · An Tan Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3558.00 IDR. It belongs on the Diary · Ivoryfield book and is not reused by another application.',
                'public_flag' => true,
                'diary_note' => 'Salon Inventory diary 3 · An Tan Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3558.00 IDR. It belongs on the Diary · Ivoryfield book and is not reused by another application.',
                'happened_on' => '2026-12-13'
            ]
        );
        SalonInventoryDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Inventory diary 4 · Riku Pham Ivoryfield · Ivoryfield'],
            [
                'location_name' => 'Salon Inventory diary 4 · Riku Pham Ivoryfield · Ivoryfield',
                'follow_up_on' => '2026-12-14',
                'entry_body' => 'Salon Inventory diary 4 · Riku Pham Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3582.00 IDR. It belongs on the Diary · Ivoryfield book and is not reused by another application.',
                'public_flag' => false,
                'diary_note' => 'Salon Inventory diary 4 · Riku Pham Ivoryfield · Ivoryfield is a salon and wellness row for Ivoryfield in Jakarta, Indonesia. The amount on this row is 3582.00 IDR. It belongs on the Diary · Ivoryfield book and is not reused by another application.',
                'happened_on' => '2026-12-14'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'salon-inventory-open'],
            [
                'title' => 'How Ivoryfield opens Salon Inventory',
                'excerpt' => 'Open Ivoryfield when the salon in Jakarta needs Salon Inventory handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Ivoryfield in Jakarta runs Salon Inventory from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'salon-inventory-monday'],
            [
                'title' => 'Salon Inventory Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Salon Inventory, then Money · Ivoryfield, then Diary · Ivoryfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
