<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomerFeedbackRetailRecord;
use App\Models\CustomerFeedbackRetailParty;
use App\Models\CustomerFeedbackRetailCash;
use App\Models\CustomerFeedbackRetailCrew;
use App\Models\CustomerFeedbackRetailSupply;
use App\Models\CustomerFeedbackRetailDiary;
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
                'name' => 'Boldlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000016',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@customer-feedback-retail.test'],
            [
                'name' => 'Elena Rossi Boldlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000000161',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@customer-feedback-retail.test'],
            [
                'name' => 'Jonas Berg Boldlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000000162',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boldlane',
            'legal_name' => 'Boldlane Customer Feedback Retail',
            'tagline' => 'Customer Feedback Retail in Paris',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '116 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000016',
            'company_email' => 'hello@customer-feedback-retail.test',
            'whatsapp' => '3300000016',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'BOLD-0016',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CustomerFeedbackRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Feedback Retail record 1 · Elena Rossi · Boldlane'],
            [
                'counter_name' => 'Customer Feedback Retail record 1 · Elena Rossi · Boldlane',
                'sku_code' => 'Paris SKU 1',
                'aisle_code' => 'Paris Aisle 1',
                'on_hand' => 18,
                'balance_due' => 344.00,
                'approved_flag' => true
            ]
        );
        CustomerFeedbackRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Feedback Retail record 2 · Jonas Berg · Boldlane'],
            [
                'counter_name' => 'Customer Feedback Retail record 2 · Jonas Berg · Boldlane',
                'sku_code' => 'Paris SKU 2',
                'aisle_code' => 'Paris Aisle 2',
                'on_hand' => 23,
                'balance_due' => 368.00,
                'approved_flag' => false
            ]
        );
        CustomerFeedbackRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Feedback Retail record 3 · Ines Rossi · Boldlane'],
            [
                'counter_name' => 'Customer Feedback Retail record 3 · Ines Rossi · Boldlane',
                'sku_code' => 'Paris SKU 3',
                'aisle_code' => 'Paris Aisle 3',
                'on_hand' => 28,
                'balance_due' => 392.00,
                'approved_flag' => true
            ]
        );
        CustomerFeedbackRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Feedback Retail record 4 · Hugo Berg · Boldlane'],
            [
                'counter_name' => 'Customer Feedback Retail record 4 · Hugo Berg · Boldlane',
                'sku_code' => 'Paris SKU 4',
                'aisle_code' => 'Paris Aisle 4',
                'on_hand' => 33,
                'balance_due' => 416.00,
                'approved_flag' => false
            ]
        );
        CustomerFeedbackRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Feedback Retail party 1 · Greta Rossi · Boldlane'],
            [
                'shopper_name' => 'Customer Feedback Retail party 1 · Greta Rossi · Boldlane',
                'loyalty_code' => 'Paris Loyalty code 1',
                'visit_count' => 18,
                'lifetime_spend' => 355.00,
                'priority_band' => 'low',
                'external_ref' => 'Paris External reference 1'
            ]
        );
        CustomerFeedbackRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Feedback Retail party 2 · Luca Berg · Boldlane'],
            [
                'shopper_name' => 'Customer Feedback Retail party 2 · Luca Berg · Boldlane',
                'loyalty_code' => 'Paris Loyalty code 2',
                'visit_count' => 23,
                'lifetime_spend' => 379.00,
                'priority_band' => 'normal',
                'external_ref' => 'Paris External reference 2'
            ]
        );
        CustomerFeedbackRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Feedback Retail party 3 · Freya Rossi · Boldlane'],
            [
                'shopper_name' => 'Customer Feedback Retail party 3 · Freya Rossi · Boldlane',
                'loyalty_code' => 'Paris Loyalty code 3',
                'visit_count' => 28,
                'lifetime_spend' => 403.00,
                'priority_band' => 'high',
                'external_ref' => 'Paris External reference 3'
            ]
        );
        CustomerFeedbackRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Feedback Retail party 4 · Mateo Berg · Boldlane'],
            [
                'shopper_name' => 'Customer Feedback Retail party 4 · Mateo Berg · Boldlane',
                'loyalty_code' => 'Paris Loyalty code 4',
                'visit_count' => 33,
                'lifetime_spend' => 427.00,
                'priority_band' => 'urgent',
                'external_ref' => 'Paris External reference 4'
            ]
        );
        CustomerFeedbackRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Feedback Retail cash 1 · Clara Rossi · Boldlane'],
            [
                'money_title' => 'Customer Feedback Retail cash 1 · Clara Rossi · Boldlane',
                'payer_name' => 'Clara Rossi',
                'net_amount' => 366.00,
                'tax_amount' => 366.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-17'
            ]
        );
        CustomerFeedbackRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Feedback Retail cash 2 · Soren Berg · Boldlane'],
            [
                'money_title' => 'Customer Feedback Retail cash 2 · Soren Berg · Boldlane',
                'payer_name' => 'Soren Berg',
                'net_amount' => 390.00,
                'tax_amount' => 390.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-18'
            ]
        );
        CustomerFeedbackRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Feedback Retail cash 3 · Petra Rossi · Boldlane'],
            [
                'money_title' => 'Customer Feedback Retail cash 3 · Petra Rossi · Boldlane',
                'payer_name' => 'Petra Rossi',
                'net_amount' => 414.00,
                'tax_amount' => 414.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-19'
            ]
        );
        CustomerFeedbackRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Feedback Retail cash 4 · Nolan Berg · Boldlane'],
            [
                'money_title' => 'Customer Feedback Retail cash 4 · Nolan Berg · Boldlane',
                'payer_name' => 'Nolan Berg',
                'net_amount' => 438.00,
                'tax_amount' => 438.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-20'
            ]
        );
        CustomerFeedbackRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Feedback Retail crew 1 · Elena Rossi Boldlane · Boldlane'],
            [
                'crew_name' => 'Customer Feedback Retail crew 1 · Elena Rossi Boldlane · Boldlane',
                'role_title' => 'Paris Role title 1',
                'phone_no' => 'Paris Phone 1',
                'skill_name' => 'Elena Rossi Boldlane',
                'crew_note' => 'Customer Feedback Retail crew 1 · Elena Rossi Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 377.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Elena Rossi Boldlane'
            ]
        );
        CustomerFeedbackRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Feedback Retail crew 2 · Jonas Berg Boldlane · Boldlane'],
            [
                'crew_name' => 'Customer Feedback Retail crew 2 · Jonas Berg Boldlane · Boldlane',
                'role_title' => 'Paris Role title 2',
                'phone_no' => 'Paris Phone 2',
                'skill_name' => 'Jonas Berg Boldlane',
                'crew_note' => 'Customer Feedback Retail crew 2 · Jonas Berg Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 401.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Jonas Berg Boldlane'
            ]
        );
        CustomerFeedbackRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Feedback Retail crew 3 · Ines Rossi Boldlane · Boldlane'],
            [
                'crew_name' => 'Customer Feedback Retail crew 3 · Ines Rossi Boldlane · Boldlane',
                'role_title' => 'Paris Role title 3',
                'phone_no' => 'Paris Phone 3',
                'skill_name' => 'Ines Rossi Boldlane',
                'crew_note' => 'Customer Feedback Retail crew 3 · Ines Rossi Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 425.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Ines Rossi Boldlane'
            ]
        );
        CustomerFeedbackRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Feedback Retail crew 4 · Hugo Berg Boldlane · Boldlane'],
            [
                'crew_name' => 'Customer Feedback Retail crew 4 · Hugo Berg Boldlane · Boldlane',
                'role_title' => 'Paris Role title 4',
                'phone_no' => 'Paris Phone 4',
                'skill_name' => 'Hugo Berg Boldlane',
                'crew_note' => 'Customer Feedback Retail crew 4 · Hugo Berg Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 449.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Hugo Berg Boldlane'
            ]
        );
        CustomerFeedbackRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Feedback Retail supply 1 · Greta Rossi Boldlane · Boldlane'],
            [
                'supplier_name' => 'Customer Feedback Retail supply 1 · Greta Rossi Boldlane · Boldlane',
                'item_name' => 'Greta Rossi Boldlane',
                'lead_days' => 18,
                'contract_until' => '2026-12-17',
                'supply_note' => 'Customer Feedback Retail supply 1 · Greta Rossi Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 388.00 EUR. It belongs on the Suppliers · Customer Feedback Retail book and is not reused by another application.',
                'currency_code' => 'Paris Currency 1'
            ]
        );
        CustomerFeedbackRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Feedback Retail supply 2 · Luca Berg Boldlane · Boldlane'],
            [
                'supplier_name' => 'Customer Feedback Retail supply 2 · Luca Berg Boldlane · Boldlane',
                'item_name' => 'Luca Berg Boldlane',
                'lead_days' => 23,
                'contract_until' => '2026-12-18',
                'supply_note' => 'Customer Feedback Retail supply 2 · Luca Berg Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 412.00 EUR. It belongs on the Suppliers · Customer Feedback Retail book and is not reused by another application.',
                'currency_code' => 'Paris Currency 2'
            ]
        );
        CustomerFeedbackRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Feedback Retail supply 3 · Freya Rossi Boldlane · Boldlane'],
            [
                'supplier_name' => 'Customer Feedback Retail supply 3 · Freya Rossi Boldlane · Boldlane',
                'item_name' => 'Freya Rossi Boldlane',
                'lead_days' => 28,
                'contract_until' => '2026-12-19',
                'supply_note' => 'Customer Feedback Retail supply 3 · Freya Rossi Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 436.00 EUR. It belongs on the Suppliers · Customer Feedback Retail book and is not reused by another application.',
                'currency_code' => 'Paris Currency 3'
            ]
        );
        CustomerFeedbackRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Feedback Retail supply 4 · Mateo Berg Boldlane · Boldlane'],
            [
                'supplier_name' => 'Customer Feedback Retail supply 4 · Mateo Berg Boldlane · Boldlane',
                'item_name' => 'Mateo Berg Boldlane',
                'lead_days' => 33,
                'contract_until' => '2026-12-20',
                'supply_note' => 'Customer Feedback Retail supply 4 · Mateo Berg Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 460.00 EUR. It belongs on the Suppliers · Customer Feedback Retail book and is not reused by another application.',
                'currency_code' => 'Paris Currency 4'
            ]
        );
        CustomerFeedbackRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Feedback Retail diary 1 · Clara Rossi Boldlane · Boldlane'],
            [
                'entry_title' => 'Customer Feedback Retail diary 1 · Clara Rossi Boldlane · Boldlane',
                'happened_on' => '2026-12-17',
                'entry_body' => 'Customer Feedback Retail diary 1 · Clara Rossi Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 399.00 EUR. It belongs on the Diary · Boldlane book and is not reused by another application.',
                'witness_name' => 'Clara Rossi Boldlane',
                'next_step' => 'Paris Next step 1',
                'diary_note' => 'Customer Feedback Retail diary 1 · Clara Rossi Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 399.00 EUR. It belongs on the Diary · Boldlane book and is not reused by another application.'
            ]
        );
        CustomerFeedbackRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Feedback Retail diary 2 · Soren Berg Boldlane · Boldlane'],
            [
                'entry_title' => 'Customer Feedback Retail diary 2 · Soren Berg Boldlane · Boldlane',
                'happened_on' => '2026-12-18',
                'entry_body' => 'Customer Feedback Retail diary 2 · Soren Berg Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 423.00 EUR. It belongs on the Diary · Boldlane book and is not reused by another application.',
                'witness_name' => 'Soren Berg Boldlane',
                'next_step' => 'Paris Next step 2',
                'diary_note' => 'Customer Feedback Retail diary 2 · Soren Berg Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 423.00 EUR. It belongs on the Diary · Boldlane book and is not reused by another application.'
            ]
        );
        CustomerFeedbackRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Feedback Retail diary 3 · Petra Rossi Boldlane · Boldlane'],
            [
                'entry_title' => 'Customer Feedback Retail diary 3 · Petra Rossi Boldlane · Boldlane',
                'happened_on' => '2026-12-19',
                'entry_body' => 'Customer Feedback Retail diary 3 · Petra Rossi Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 447.00 EUR. It belongs on the Diary · Boldlane book and is not reused by another application.',
                'witness_name' => 'Petra Rossi Boldlane',
                'next_step' => 'Paris Next step 3',
                'diary_note' => 'Customer Feedback Retail diary 3 · Petra Rossi Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 447.00 EUR. It belongs on the Diary · Boldlane book and is not reused by another application.'
            ]
        );
        CustomerFeedbackRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Feedback Retail diary 4 · Nolan Berg Boldlane · Boldlane'],
            [
                'entry_title' => 'Customer Feedback Retail diary 4 · Nolan Berg Boldlane · Boldlane',
                'happened_on' => '2026-12-20',
                'entry_body' => 'Customer Feedback Retail diary 4 · Nolan Berg Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 471.00 EUR. It belongs on the Diary · Boldlane book and is not reused by another application.',
                'witness_name' => 'Nolan Berg Boldlane',
                'next_step' => 'Paris Next step 4',
                'diary_note' => 'Customer Feedback Retail diary 4 · Nolan Berg Boldlane · Boldlane is a retail row for Boldlane in Paris, France. The amount on this row is 471.00 EUR. It belongs on the Diary · Boldlane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'customer-feedback-retail-open'],
            [
                'title' => 'How Boldlane opens Customer Feedback Retail',
                'excerpt' => 'For retail in Paris, Boldlane uses Customer Feedback Retail instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Boldlane in Paris runs Customer Feedback Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'customer-feedback-retail-monday'],
            [
                'title' => 'Customer Feedback Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Customer Feedback Retail, then Money · Boldlane, then Diary · Boldlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
