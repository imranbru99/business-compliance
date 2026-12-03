<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessComplianceRecord;
use App\Models\BusinessComplianceParty;
use App\Models\BusinessComplianceCash;
use App\Models\BusinessComplianceCrew;
use App\Models\BusinessComplianceSupply;
use App\Models\BusinessComplianceDiary;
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
                'name' => 'Fablepoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000932',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-compliance.test'],
            [
                'name' => 'Mateo Costa Fablepoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000009321',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-compliance.test'],
            [
                'name' => 'Sofia Almeida Fablepoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000009322',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fablepoint',
            'legal_name' => 'Fablepoint Business Compliance',
            'tagline' => 'Business Compliance in Santiago',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '1032 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000932',
            'company_email' => 'hello@business-compliance.test',
            'whatsapp' => '5600000932',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'FABL-0932',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Business Compliance record 1 · Mateo Costa Fablepoint · Fablepoint'],
            [
                'control_name' => 'Business Compliance record 1 · Mateo Costa Fablepoint · Fablepoint',
                'rule_ref' => 'Santiago Rule reference 1',
                'passed_check' => true,
                'job_title' => 'Santiago Job title 1',
                'client_name' => 'Mateo Costa Fablepoint',
                'balance_due' => 3348.00
            ]
        );
        BusinessComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Business Compliance record 2 · Sofia Almeida Fablepoint · Fablepoint'],
            [
                'control_name' => 'Business Compliance record 2 · Sofia Almeida Fablepoint · Fablepoint',
                'rule_ref' => 'Santiago Rule reference 2',
                'passed_check' => false,
                'job_title' => 'Santiago Job title 2',
                'client_name' => 'Sofia Almeida Fablepoint',
                'balance_due' => 3372.00
            ]
        );
        BusinessComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Business Compliance record 3 · Camila Costa Fablepoint · Fablepoint'],
            [
                'control_name' => 'Business Compliance record 3 · Camila Costa Fablepoint · Fablepoint',
                'rule_ref' => 'Santiago Rule reference 3',
                'passed_check' => true,
                'job_title' => 'Santiago Job title 3',
                'client_name' => 'Camila Costa Fablepoint',
                'balance_due' => 3396.00
            ]
        );
        BusinessComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Business Compliance record 4 · Andre Almeida Fablepoint · Fablepoint'],
            [
                'control_name' => 'Business Compliance record 4 · Andre Almeida Fablepoint · Fablepoint',
                'rule_ref' => 'Santiago Rule reference 4',
                'passed_check' => false,
                'job_title' => 'Santiago Job title 4',
                'client_name' => 'Andre Almeida Fablepoint',
                'balance_due' => 3420.00
            ]
        );
        BusinessComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Business Compliance party 1 · Lucia Costa Fablepoint · Fablepoint'],
            [
                'account_name' => 'Business Compliance party 1 · Lucia Costa Fablepoint · Fablepoint',
                'phone_no' => 'Santiago Phone 1',
                'city_name' => 'Lucia Costa Fablepoint',
                'reference_code' => 'Santiago Reference 1',
                'handler_name' => 'Lucia Costa Fablepoint',
                'source_name' => 'Lucia Costa Fablepoint'
            ]
        );
        BusinessComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Business Compliance party 2 · Diego Almeida Fablepoint · Fablepoint'],
            [
                'account_name' => 'Business Compliance party 2 · Diego Almeida Fablepoint · Fablepoint',
                'phone_no' => 'Santiago Phone 2',
                'city_name' => 'Diego Almeida Fablepoint',
                'reference_code' => 'Santiago Reference 2',
                'handler_name' => 'Diego Almeida Fablepoint',
                'source_name' => 'Diego Almeida Fablepoint'
            ]
        );
        BusinessComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Business Compliance party 3 · Valentina Costa Fablepoint · Fablepoint'],
            [
                'account_name' => 'Business Compliance party 3 · Valentina Costa Fablepoint · Fablepoint',
                'phone_no' => 'Santiago Phone 3',
                'city_name' => 'Valentina Costa Fablepoint',
                'reference_code' => 'Santiago Reference 3',
                'handler_name' => 'Valentina Costa Fablepoint',
                'source_name' => 'Valentina Costa Fablepoint'
            ]
        );
        BusinessComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Business Compliance party 4 · Noah Almeida Fablepoint · Fablepoint'],
            [
                'account_name' => 'Business Compliance party 4 · Noah Almeida Fablepoint · Fablepoint',
                'phone_no' => 'Santiago Phone 4',
                'city_name' => 'Noah Almeida Fablepoint',
                'reference_code' => 'Santiago Reference 4',
                'handler_name' => 'Noah Almeida Fablepoint',
                'source_name' => 'Noah Almeida Fablepoint'
            ]
        );
        BusinessComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Business Compliance cash 1 · Isabella Costa Fablepoint · Fablepoint'],
            [
                'money_title' => 'Business Compliance cash 1 · Isabella Costa Fablepoint · Fablepoint',
                'payer_name' => 'Isabella Costa Fablepoint',
                'issued_on' => '2026-12-15',
                'net_amount' => 3370.00,
                'tax_amount' => 3370.00,
                'late_fee' => 3370.00
            ]
        );
        BusinessComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Business Compliance cash 2 · Leo Almeida Fablepoint · Fablepoint'],
            [
                'money_title' => 'Business Compliance cash 2 · Leo Almeida Fablepoint · Fablepoint',
                'payer_name' => 'Leo Almeida Fablepoint',
                'issued_on' => '2026-12-16',
                'net_amount' => 3394.00,
                'tax_amount' => 3394.00,
                'late_fee' => 3394.00
            ]
        );
        BusinessComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Business Compliance cash 3 · Maya Costa Fablepoint · Fablepoint'],
            [
                'money_title' => 'Business Compliance cash 3 · Maya Costa Fablepoint · Fablepoint',
                'payer_name' => 'Maya Costa Fablepoint',
                'issued_on' => '2026-12-17',
                'net_amount' => 3418.00,
                'tax_amount' => 3418.00,
                'late_fee' => 3418.00
            ]
        );
        BusinessComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Business Compliance cash 4 · Owen Almeida Fablepoint · Fablepoint'],
            [
                'money_title' => 'Business Compliance cash 4 · Owen Almeida Fablepoint · Fablepoint',
                'payer_name' => 'Owen Almeida Fablepoint',
                'issued_on' => '2026-12-18',
                'net_amount' => 3442.00,
                'tax_amount' => 3442.00,
                'late_fee' => 3442.00
            ]
        );
        BusinessComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Compliance crew 1 · Mateo Costa Fablepoint · Fablepoint'],
            [
                'crew_name' => 'Business Compliance crew 1 · Mateo Costa Fablepoint · Fablepoint',
                'role_title' => 'Santiago Role title 1',
                'shift_name' => 'open',
                'active_crew' => true,
                'station_name' => 'Mateo Costa Fablepoint',
                'overtime_ok' => true
            ]
        );
        BusinessComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Compliance crew 2 · Sofia Almeida Fablepoint · Fablepoint'],
            [
                'crew_name' => 'Business Compliance crew 2 · Sofia Almeida Fablepoint · Fablepoint',
                'role_title' => 'Santiago Role title 2',
                'shift_name' => 'mid',
                'active_crew' => false,
                'station_name' => 'Sofia Almeida Fablepoint',
                'overtime_ok' => false
            ]
        );
        BusinessComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Compliance crew 3 · Camila Costa Fablepoint · Fablepoint'],
            [
                'crew_name' => 'Business Compliance crew 3 · Camila Costa Fablepoint · Fablepoint',
                'role_title' => 'Santiago Role title 3',
                'shift_name' => 'close',
                'active_crew' => true,
                'station_name' => 'Camila Costa Fablepoint',
                'overtime_ok' => true
            ]
        );
        BusinessComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Compliance crew 4 · Andre Almeida Fablepoint · Fablepoint'],
            [
                'crew_name' => 'Business Compliance crew 4 · Andre Almeida Fablepoint · Fablepoint',
                'role_title' => 'Santiago Role title 4',
                'shift_name' => 'night',
                'active_crew' => false,
                'station_name' => 'Andre Almeida Fablepoint',
                'overtime_ok' => false
            ]
        );
        BusinessComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Compliance supply 1 · Lucia Costa Fablepoint · Fablepoint'],
            [
                'supplier_name' => 'Business Compliance supply 1 · Lucia Costa Fablepoint · Fablepoint',
                'item_name' => 'Lucia Costa Fablepoint',
                'pack_qty' => 34,
                'last_cost' => 3392.00,
                'warehouse_name' => 'Lucia Costa Fablepoint',
                'supply_note' => 'Business Compliance supply 1 · Lucia Costa Fablepoint · Fablepoint is a local business row for Fablepoint in Santiago, Chile. The amount on this row is 3392.00 CLP. It belongs on the Suppliers · Business Compliance book and is not reused by another application.'
            ]
        );
        BusinessComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Compliance supply 2 · Diego Almeida Fablepoint · Fablepoint'],
            [
                'supplier_name' => 'Business Compliance supply 2 · Diego Almeida Fablepoint · Fablepoint',
                'item_name' => 'Diego Almeida Fablepoint',
                'pack_qty' => 39,
                'last_cost' => 3416.00,
                'warehouse_name' => 'Diego Almeida Fablepoint',
                'supply_note' => 'Business Compliance supply 2 · Diego Almeida Fablepoint · Fablepoint is a local business row for Fablepoint in Santiago, Chile. The amount on this row is 3416.00 CLP. It belongs on the Suppliers · Business Compliance book and is not reused by another application.'
            ]
        );
        BusinessComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Compliance supply 3 · Valentina Costa Fablepoint · Fablepoint'],
            [
                'supplier_name' => 'Business Compliance supply 3 · Valentina Costa Fablepoint · Fablepoint',
                'item_name' => 'Valentina Costa Fablepoint',
                'pack_qty' => 44,
                'last_cost' => 3440.00,
                'warehouse_name' => 'Valentina Costa Fablepoint',
                'supply_note' => 'Business Compliance supply 3 · Valentina Costa Fablepoint · Fablepoint is a local business row for Fablepoint in Santiago, Chile. The amount on this row is 3440.00 CLP. It belongs on the Suppliers · Business Compliance book and is not reused by another application.'
            ]
        );
        BusinessComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Compliance supply 4 · Noah Almeida Fablepoint · Fablepoint'],
            [
                'supplier_name' => 'Business Compliance supply 4 · Noah Almeida Fablepoint · Fablepoint',
                'item_name' => 'Noah Almeida Fablepoint',
                'pack_qty' => 49,
                'last_cost' => 3464.00,
                'warehouse_name' => 'Noah Almeida Fablepoint',
                'supply_note' => 'Business Compliance supply 4 · Noah Almeida Fablepoint · Fablepoint is a local business row for Fablepoint in Santiago, Chile. The amount on this row is 3464.00 CLP. It belongs on the Suppliers · Business Compliance book and is not reused by another application.'
            ]
        );
        BusinessComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Compliance diary 1 · Isabella Costa Fablepoint · Fablepoint'],
            [
                'entry_title' => 'Business Compliance diary 1 · Isabella Costa Fablepoint · Fablepoint',
                'happened_on' => '2026-12-15',
                'owner_name' => 'Isabella Costa Fablepoint',
                'severity' => 'info',
                'cost_impact' => 3403.00,
                'next_step' => 'Santiago Next step 1'
            ]
        );
        BusinessComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Compliance diary 2 · Leo Almeida Fablepoint · Fablepoint'],
            [
                'entry_title' => 'Business Compliance diary 2 · Leo Almeida Fablepoint · Fablepoint',
                'happened_on' => '2026-12-16',
                'owner_name' => 'Leo Almeida Fablepoint',
                'severity' => 'watch',
                'cost_impact' => 3427.00,
                'next_step' => 'Santiago Next step 2'
            ]
        );
        BusinessComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Compliance diary 3 · Maya Costa Fablepoint · Fablepoint'],
            [
                'entry_title' => 'Business Compliance diary 3 · Maya Costa Fablepoint · Fablepoint',
                'happened_on' => '2026-12-17',
                'owner_name' => 'Maya Costa Fablepoint',
                'severity' => 'act',
                'cost_impact' => 3451.00,
                'next_step' => 'Santiago Next step 3'
            ]
        );
        BusinessComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Compliance diary 4 · Owen Almeida Fablepoint · Fablepoint'],
            [
                'entry_title' => 'Business Compliance diary 4 · Owen Almeida Fablepoint · Fablepoint',
                'happened_on' => '2026-12-18',
                'owner_name' => 'Owen Almeida Fablepoint',
                'severity' => 'stop',
                'cost_impact' => 3475.00,
                'next_step' => 'Santiago Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-compliance-open'],
            [
                'title' => 'How Fablepoint opens Business Compliance',
                'excerpt' => 'Business Compliance at Fablepoint is how a Santiago desk opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Fablepoint in Santiago runs Business Compliance from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-compliance-monday'],
            [
                'title' => 'Business Compliance Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Compliance, then Money · Fablepoint, then Diary · Fablepoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
