<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PurchaseOrderRetailRecord;
use App\Models\PurchaseOrderRetailParty;
use App\Models\PurchaseOrderRetailCash;
use App\Models\PurchaseOrderRetailCrew;
use App\Models\PurchaseOrderRetailSupply;
use App\Models\PurchaseOrderRetailDiary;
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
                'name' => 'Oaklane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4600000021',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@purchase-order-retail.test'],
            [
                'name' => 'Elena Berg Oaklane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+46000000211',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@purchase-order-retail.test'],
            [
                'name' => 'Jonas Rossi Oaklane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+46000000212',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oaklane',
            'legal_name' => 'Oaklane Purchase Order Retail',
            'tagline' => 'Purchase Order Retail in Stockholm',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sweden',
            'city' => 'Stockholm',
            'currency' => 'SEK',
            'address' => '121 Drottninggatan, Stockholm, Sweden',
            'timezone' => 'Europe/Stockholm',
            'locale' => 'sv_SE',
            'company_phone' => '+4600000021',
            'company_email' => 'hello@purchase-order-retail.test',
            'whatsapp' => '4600000021',
            'service_area' => 'Stockholm, Sweden',
            'tax_name' => 'Moms',
            'tax_rate' => '25',
            'invoice_prefix' => 'OAKL-0021',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PurchaseOrderRetailRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Retail record 1 · Elena Berg · Oaklane'],
            [
                'po_number' => 'Purchase Order Retail record 1 · Elena Berg · Oaklane',
                'vendor_name' => 'Elena Berg',
                'needed_by' => '2026-12-22',
                'line_count' => 23,
                'owner_name' => 'Elena Berg',
                'renewal_on' => '2026-12-22'
            ]
        );
        PurchaseOrderRetailRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Retail record 2 · Jonas Rossi · Oaklane'],
            [
                'po_number' => 'Purchase Order Retail record 2 · Jonas Rossi · Oaklane',
                'vendor_name' => 'Jonas Rossi',
                'needed_by' => '2026-12-23',
                'line_count' => 28,
                'owner_name' => 'Jonas Rossi',
                'renewal_on' => '2026-12-23'
            ]
        );
        PurchaseOrderRetailRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Retail record 3 · Ines Berg · Oaklane'],
            [
                'po_number' => 'Purchase Order Retail record 3 · Ines Berg · Oaklane',
                'vendor_name' => 'Ines Berg',
                'needed_by' => '2026-12-24',
                'line_count' => 33,
                'owner_name' => 'Ines Berg',
                'renewal_on' => '2026-12-24'
            ]
        );
        PurchaseOrderRetailRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Retail record 4 · Hugo Rossi · Oaklane'],
            [
                'po_number' => 'Purchase Order Retail record 4 · Hugo Rossi · Oaklane',
                'vendor_name' => 'Hugo Rossi',
                'needed_by' => '2026-12-25',
                'line_count' => 38,
                'owner_name' => 'Hugo Rossi',
                'renewal_on' => '2026-12-25'
            ]
        );
        PurchaseOrderRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Purchase Order Retail party 1 · Greta Berg · Oaklane'],
            [
                'shopper_name' => 'Purchase Order Retail party 1 · Greta Berg · Oaklane',
                'loyalty_code' => 'Stockholm Loyalty code 1',
                'visit_count' => 23,
                'lifetime_spend' => 450.00,
                'tax_amount' => 450.00,
                'condition_note' => 'Purchase Order Retail party 1 · Greta Berg · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 450.00 SEK. It belongs on the Accounts · Purchase Order Retail book and is not reused by another application.'
            ]
        );
        PurchaseOrderRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Purchase Order Retail party 2 · Luca Rossi · Oaklane'],
            [
                'shopper_name' => 'Purchase Order Retail party 2 · Luca Rossi · Oaklane',
                'loyalty_code' => 'Stockholm Loyalty code 2',
                'visit_count' => 28,
                'lifetime_spend' => 474.00,
                'tax_amount' => 474.00,
                'condition_note' => 'Purchase Order Retail party 2 · Luca Rossi · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 474.00 SEK. It belongs on the Accounts · Purchase Order Retail book and is not reused by another application.'
            ]
        );
        PurchaseOrderRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Purchase Order Retail party 3 · Freya Berg · Oaklane'],
            [
                'shopper_name' => 'Purchase Order Retail party 3 · Freya Berg · Oaklane',
                'loyalty_code' => 'Stockholm Loyalty code 3',
                'visit_count' => 33,
                'lifetime_spend' => 498.00,
                'tax_amount' => 498.00,
                'condition_note' => 'Purchase Order Retail party 3 · Freya Berg · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 498.00 SEK. It belongs on the Accounts · Purchase Order Retail book and is not reused by another application.'
            ]
        );
        PurchaseOrderRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Purchase Order Retail party 4 · Mateo Rossi · Oaklane'],
            [
                'shopper_name' => 'Purchase Order Retail party 4 · Mateo Rossi · Oaklane',
                'loyalty_code' => 'Stockholm Loyalty code 4',
                'visit_count' => 38,
                'lifetime_spend' => 522.00,
                'tax_amount' => 522.00,
                'condition_note' => 'Purchase Order Retail party 4 · Mateo Rossi · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 522.00 SEK. It belongs on the Accounts · Purchase Order Retail book and is not reused by another application.'
            ]
        );
        PurchaseOrderRetailCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Retail cash 1 · Clara Berg · Oaklane'],
            [
                'money_title' => 'Purchase Order Retail cash 1 · Clara Berg · Oaklane',
                'payer_name' => 'Clara Berg',
                'net_amount' => 461.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-22',
                'late_fee' => 461.00
            ]
        );
        PurchaseOrderRetailCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Retail cash 2 · Soren Rossi · Oaklane'],
            [
                'money_title' => 'Purchase Order Retail cash 2 · Soren Rossi · Oaklane',
                'payer_name' => 'Soren Rossi',
                'net_amount' => 485.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-23',
                'late_fee' => 485.00
            ]
        );
        PurchaseOrderRetailCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Retail cash 3 · Petra Berg · Oaklane'],
            [
                'money_title' => 'Purchase Order Retail cash 3 · Petra Berg · Oaklane',
                'payer_name' => 'Petra Berg',
                'net_amount' => 509.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-24',
                'late_fee' => 509.00
            ]
        );
        PurchaseOrderRetailCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Retail cash 4 · Nolan Rossi · Oaklane'],
            [
                'money_title' => 'Purchase Order Retail cash 4 · Nolan Rossi · Oaklane',
                'payer_name' => 'Nolan Rossi',
                'net_amount' => 533.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-25',
                'late_fee' => 533.00
            ]
        );
        PurchaseOrderRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Retail crew 1 · Elena Berg Oaklane · Oaklane'],
            [
                'crew_name' => 'Purchase Order Retail crew 1 · Elena Berg Oaklane · Oaklane',
                'role_title' => 'Stockholm Role title 1',
                'hired_on' => '2026-12-22',
                'active_crew' => true,
                'crew_note' => 'Purchase Order Retail crew 1 · Elena Berg Oaklane · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 472.00 SEK. It belongs on the Crew · Stockholm book and is not reused by another application.',
                'language_name' => 'Elena Berg Oaklane'
            ]
        );
        PurchaseOrderRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Retail crew 2 · Jonas Rossi Oaklane · Oaklane'],
            [
                'crew_name' => 'Purchase Order Retail crew 2 · Jonas Rossi Oaklane · Oaklane',
                'role_title' => 'Stockholm Role title 2',
                'hired_on' => '2026-12-23',
                'active_crew' => false,
                'crew_note' => 'Purchase Order Retail crew 2 · Jonas Rossi Oaklane · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 496.00 SEK. It belongs on the Crew · Stockholm book and is not reused by another application.',
                'language_name' => 'Jonas Rossi Oaklane'
            ]
        );
        PurchaseOrderRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Retail crew 3 · Ines Berg Oaklane · Oaklane'],
            [
                'crew_name' => 'Purchase Order Retail crew 3 · Ines Berg Oaklane · Oaklane',
                'role_title' => 'Stockholm Role title 3',
                'hired_on' => '2026-12-24',
                'active_crew' => true,
                'crew_note' => 'Purchase Order Retail crew 3 · Ines Berg Oaklane · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 520.00 SEK. It belongs on the Crew · Stockholm book and is not reused by another application.',
                'language_name' => 'Ines Berg Oaklane'
            ]
        );
        PurchaseOrderRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Retail crew 4 · Hugo Rossi Oaklane · Oaklane'],
            [
                'crew_name' => 'Purchase Order Retail crew 4 · Hugo Rossi Oaklane · Oaklane',
                'role_title' => 'Stockholm Role title 4',
                'hired_on' => '2026-12-25',
                'active_crew' => false,
                'crew_note' => 'Purchase Order Retail crew 4 · Hugo Rossi Oaklane · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 544.00 SEK. It belongs on the Crew · Stockholm book and is not reused by another application.',
                'language_name' => 'Hugo Rossi Oaklane'
            ]
        );
        PurchaseOrderRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Retail supply 1 · Greta Berg Oaklane · Oaklane'],
            [
                'supplier_name' => 'Purchase Order Retail supply 1 · Greta Berg Oaklane · Oaklane',
                'item_name' => 'Greta Berg Oaklane',
                'next_delivery' => '2026-12-22',
                'contract_until' => '2026-12-22',
                'tax_number' => 'Stockholm Tax number 1',
                'currency_code' => 'Stockholm Currency 1'
            ]
        );
        PurchaseOrderRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Retail supply 2 · Luca Rossi Oaklane · Oaklane'],
            [
                'supplier_name' => 'Purchase Order Retail supply 2 · Luca Rossi Oaklane · Oaklane',
                'item_name' => 'Luca Rossi Oaklane',
                'next_delivery' => '2026-12-23',
                'contract_until' => '2026-12-23',
                'tax_number' => 'Stockholm Tax number 2',
                'currency_code' => 'Stockholm Currency 2'
            ]
        );
        PurchaseOrderRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Retail supply 3 · Freya Berg Oaklane · Oaklane'],
            [
                'supplier_name' => 'Purchase Order Retail supply 3 · Freya Berg Oaklane · Oaklane',
                'item_name' => 'Freya Berg Oaklane',
                'next_delivery' => '2026-12-24',
                'contract_until' => '2026-12-24',
                'tax_number' => 'Stockholm Tax number 3',
                'currency_code' => 'Stockholm Currency 3'
            ]
        );
        PurchaseOrderRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Retail supply 4 · Mateo Rossi Oaklane · Oaklane'],
            [
                'supplier_name' => 'Purchase Order Retail supply 4 · Mateo Rossi Oaklane · Oaklane',
                'item_name' => 'Mateo Rossi Oaklane',
                'next_delivery' => '2026-12-25',
                'contract_until' => '2026-12-25',
                'tax_number' => 'Stockholm Tax number 4',
                'currency_code' => 'Stockholm Currency 4'
            ]
        );
        PurchaseOrderRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Retail diary 1 · Clara Berg Oaklane · Oaklane'],
            [
                'entry_title' => 'Purchase Order Retail diary 1 · Clara Berg Oaklane · Oaklane',
                'happened_on' => '2026-12-22',
                'attachment_ref' => 'Stockholm File reference 1',
                'public_flag' => true,
                'next_step' => 'Stockholm Next step 1',
                'diary_note' => 'Purchase Order Retail diary 1 · Clara Berg Oaklane · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 494.00 SEK. It belongs on the Diary · Oaklane book and is not reused by another application.'
            ]
        );
        PurchaseOrderRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Retail diary 2 · Soren Rossi Oaklane · Oaklane'],
            [
                'entry_title' => 'Purchase Order Retail diary 2 · Soren Rossi Oaklane · Oaklane',
                'happened_on' => '2026-12-23',
                'attachment_ref' => 'Stockholm File reference 2',
                'public_flag' => false,
                'next_step' => 'Stockholm Next step 2',
                'diary_note' => 'Purchase Order Retail diary 2 · Soren Rossi Oaklane · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 518.00 SEK. It belongs on the Diary · Oaklane book and is not reused by another application.'
            ]
        );
        PurchaseOrderRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Retail diary 3 · Petra Berg Oaklane · Oaklane'],
            [
                'entry_title' => 'Purchase Order Retail diary 3 · Petra Berg Oaklane · Oaklane',
                'happened_on' => '2026-12-24',
                'attachment_ref' => 'Stockholm File reference 3',
                'public_flag' => true,
                'next_step' => 'Stockholm Next step 3',
                'diary_note' => 'Purchase Order Retail diary 3 · Petra Berg Oaklane · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 542.00 SEK. It belongs on the Diary · Oaklane book and is not reused by another application.'
            ]
        );
        PurchaseOrderRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Retail diary 4 · Nolan Rossi Oaklane · Oaklane'],
            [
                'entry_title' => 'Purchase Order Retail diary 4 · Nolan Rossi Oaklane · Oaklane',
                'happened_on' => '2026-12-25',
                'attachment_ref' => 'Stockholm File reference 4',
                'public_flag' => false,
                'next_step' => 'Stockholm Next step 4',
                'diary_note' => 'Purchase Order Retail diary 4 · Nolan Rossi Oaklane · Oaklane is a retail row for Oaklane in Stockholm, Sweden. The amount on this row is 566.00 SEK. It belongs on the Diary · Oaklane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'purchase-order-retail-open'],
            [
                'title' => 'How Oaklane opens Purchase Order Retail',
                'excerpt' => 'Open Oaklane when the shop in Stockholm needs Purchase Order Retail handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Oaklane in Stockholm runs Purchase Order Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'purchase-order-retail-monday'],
            [
                'title' => 'Purchase Order Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Purchase Order Retail, then Money · Oaklane, then Diary · Oaklane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
