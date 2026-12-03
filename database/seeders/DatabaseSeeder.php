<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleKpiRecord;
use App\Models\WholesaleKpiParty;
use App\Models\WholesaleKpiCash;
use App\Models\WholesaleKpiCrew;
use App\Models\WholesaleKpiSupply;
use App\Models\WholesaleKpiDiary;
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
                'name' => 'Vividbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000798',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-kpi.test'],
            [
                'name' => 'Elena Lind Vividbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000007981',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-kpi.test'],
            [
                'name' => 'Jonas Keller Vividbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000007982',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividbarn',
            'legal_name' => 'Vividbarn Wholesale KPI',
            'tagline' => 'Wholesale KPI in Paris',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '898 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000798',
            'company_email' => 'hello@wholesale-kpi.test',
            'whatsapp' => '3300000798',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'VIVI-0798',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleKpiRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale KPI record 1 · Elena Lind Vividbarn · Vividbarn'],
            [
                'order_no' => 'Wholesale KPI record 1 · Elena Lind Vividbarn · Vividbarn',
                'account_name' => 'Elena Lind Vividbarn',
                'priority_band' => 'low',
                'tax_amount' => 802.00,
                'source_name' => 'Elena Lind Vividbarn',
                'sequence_no' => 80
            ]
        );
        WholesaleKpiRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale KPI record 2 · Jonas Keller Vividbarn · Vividbarn'],
            [
                'order_no' => 'Wholesale KPI record 2 · Jonas Keller Vividbarn · Vividbarn',
                'account_name' => 'Jonas Keller Vividbarn',
                'priority_band' => 'normal',
                'tax_amount' => 826.00,
                'source_name' => 'Jonas Keller Vividbarn',
                'sequence_no' => 85
            ]
        );
        WholesaleKpiRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale KPI record 3 · Ines Lind Vividbarn · Vividbarn'],
            [
                'order_no' => 'Wholesale KPI record 3 · Ines Lind Vividbarn · Vividbarn',
                'account_name' => 'Ines Lind Vividbarn',
                'priority_band' => 'high',
                'tax_amount' => 850.00,
                'source_name' => 'Ines Lind Vividbarn',
                'sequence_no' => 90
            ]
        );
        WholesaleKpiRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale KPI record 4 · Hugo Keller Vividbarn · Vividbarn'],
            [
                'order_no' => 'Wholesale KPI record 4 · Hugo Keller Vividbarn · Vividbarn',
                'account_name' => 'Hugo Keller Vividbarn',
                'priority_band' => 'urgent',
                'tax_amount' => 874.00,
                'source_name' => 'Hugo Keller Vividbarn',
                'sequence_no' => 5
            ]
        );
        WholesaleKpiParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale KPI party 1 · Greta Lind Vividbarn · Vividbarn'],
            [
                'account_name' => 'Wholesale KPI party 1 · Greta Lind Vividbarn · Vividbarn',
                'contact_name' => 'Greta Lind Vividbarn',
                'channel_name' => 'Greta Lind Vividbarn',
                'quantity_count' => 80,
                'handler_name' => 'Greta Lind Vividbarn',
                'condition_note' => 'Wholesale KPI party 1 · Greta Lind Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 813.00 EUR. It belongs on the Accounts · Wholesale KPI book and is not reused by another application.'
            ]
        );
        WholesaleKpiParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale KPI party 2 · Luca Keller Vividbarn · Vividbarn'],
            [
                'account_name' => 'Wholesale KPI party 2 · Luca Keller Vividbarn · Vividbarn',
                'contact_name' => 'Luca Keller Vividbarn',
                'channel_name' => 'Luca Keller Vividbarn',
                'quantity_count' => 85,
                'handler_name' => 'Luca Keller Vividbarn',
                'condition_note' => 'Wholesale KPI party 2 · Luca Keller Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 837.00 EUR. It belongs on the Accounts · Wholesale KPI book and is not reused by another application.'
            ]
        );
        WholesaleKpiParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale KPI party 3 · Freya Lind Vividbarn · Vividbarn'],
            [
                'account_name' => 'Wholesale KPI party 3 · Freya Lind Vividbarn · Vividbarn',
                'contact_name' => 'Freya Lind Vividbarn',
                'channel_name' => 'Freya Lind Vividbarn',
                'quantity_count' => 90,
                'handler_name' => 'Freya Lind Vividbarn',
                'condition_note' => 'Wholesale KPI party 3 · Freya Lind Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 861.00 EUR. It belongs on the Accounts · Wholesale KPI book and is not reused by another application.'
            ]
        );
        WholesaleKpiParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale KPI party 4 · Mateo Keller Vividbarn · Vividbarn'],
            [
                'account_name' => 'Wholesale KPI party 4 · Mateo Keller Vividbarn · Vividbarn',
                'contact_name' => 'Mateo Keller Vividbarn',
                'channel_name' => 'Mateo Keller Vividbarn',
                'quantity_count' => 5,
                'handler_name' => 'Mateo Keller Vividbarn',
                'condition_note' => 'Wholesale KPI party 4 · Mateo Keller Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 885.00 EUR. It belongs on the Accounts · Wholesale KPI book and is not reused by another application.'
            ]
        );
        WholesaleKpiCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale KPI cash 1 · Clara Lind Vividbarn · Vividbarn'],
            [
                'reference_code' => 'Wholesale KPI cash 1 · Clara Lind Vividbarn · Vividbarn',
                'chase_on' => '2026-12-16',
                'late_fee' => 824.00,
                'money_note' => 'Wholesale KPI cash 1 · Clara Lind Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 824.00 EUR. It belongs on the Money · Vividbarn book and is not reused by another application.',
                'issued_on' => '2026-12-16',
                'net_amount' => 824.00
            ]
        );
        WholesaleKpiCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale KPI cash 2 · Soren Keller Vividbarn · Vividbarn'],
            [
                'reference_code' => 'Wholesale KPI cash 2 · Soren Keller Vividbarn · Vividbarn',
                'chase_on' => '2026-12-17',
                'late_fee' => 848.00,
                'money_note' => 'Wholesale KPI cash 2 · Soren Keller Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 848.00 EUR. It belongs on the Money · Vividbarn book and is not reused by another application.',
                'issued_on' => '2026-12-17',
                'net_amount' => 848.00
            ]
        );
        WholesaleKpiCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale KPI cash 3 · Petra Lind Vividbarn · Vividbarn'],
            [
                'reference_code' => 'Wholesale KPI cash 3 · Petra Lind Vividbarn · Vividbarn',
                'chase_on' => '2026-12-18',
                'late_fee' => 872.00,
                'money_note' => 'Wholesale KPI cash 3 · Petra Lind Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 872.00 EUR. It belongs on the Money · Vividbarn book and is not reused by another application.',
                'issued_on' => '2026-12-18',
                'net_amount' => 872.00
            ]
        );
        WholesaleKpiCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale KPI cash 4 · Nolan Keller Vividbarn · Vividbarn'],
            [
                'reference_code' => 'Wholesale KPI cash 4 · Nolan Keller Vividbarn · Vividbarn',
                'chase_on' => '2026-12-19',
                'late_fee' => 896.00,
                'money_note' => 'Wholesale KPI cash 4 · Nolan Keller Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 896.00 EUR. It belongs on the Money · Vividbarn book and is not reused by another application.',
                'issued_on' => '2026-12-19',
                'net_amount' => 896.00
            ]
        );
        WholesaleKpiCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale KPI crew 1 · Elena Lind Vividbarn · Vividbarn'],
            [
                'station_name' => 'Wholesale KPI crew 1 · Elena Lind Vividbarn · Vividbarn',
                'emergency_name' => 'Elena Lind Vividbarn',
                'language_name' => 'Elena Lind Vividbarn',
                'shift_name' => 'open',
                'hired_on' => '2026-12-16',
                'active_crew' => true
            ]
        );
        WholesaleKpiCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale KPI crew 2 · Jonas Keller Vividbarn · Vividbarn'],
            [
                'station_name' => 'Wholesale KPI crew 2 · Jonas Keller Vividbarn · Vividbarn',
                'emergency_name' => 'Jonas Keller Vividbarn',
                'language_name' => 'Jonas Keller Vividbarn',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-17',
                'active_crew' => false
            ]
        );
        WholesaleKpiCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale KPI crew 3 · Ines Lind Vividbarn · Vividbarn'],
            [
                'station_name' => 'Wholesale KPI crew 3 · Ines Lind Vividbarn · Vividbarn',
                'emergency_name' => 'Ines Lind Vividbarn',
                'language_name' => 'Ines Lind Vividbarn',
                'shift_name' => 'close',
                'hired_on' => '2026-12-18',
                'active_crew' => true
            ]
        );
        WholesaleKpiCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale KPI crew 4 · Hugo Keller Vividbarn · Vividbarn'],
            [
                'station_name' => 'Wholesale KPI crew 4 · Hugo Keller Vividbarn · Vividbarn',
                'emergency_name' => 'Hugo Keller Vividbarn',
                'language_name' => 'Hugo Keller Vividbarn',
                'shift_name' => 'night',
                'hired_on' => '2026-12-19',
                'active_crew' => false
            ]
        );
        WholesaleKpiSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale KPI supply 1 · Greta Lind Vividbarn · Vividbarn'],
            [
                'sku_code' => 'Wholesale KPI supply 1 · Greta Lind Vividbarn · Vividbarn',
                'next_delivery' => '2026-12-16',
                'preferred' => true,
                'min_order' => 80,
                'contract_until' => '2026-12-16',
                'currency_code' => 'Paris Currency 1'
            ]
        );
        WholesaleKpiSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale KPI supply 2 · Luca Keller Vividbarn · Vividbarn'],
            [
                'sku_code' => 'Wholesale KPI supply 2 · Luca Keller Vividbarn · Vividbarn',
                'next_delivery' => '2026-12-17',
                'preferred' => false,
                'min_order' => 85,
                'contract_until' => '2026-12-17',
                'currency_code' => 'Paris Currency 2'
            ]
        );
        WholesaleKpiSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale KPI supply 3 · Freya Lind Vividbarn · Vividbarn'],
            [
                'sku_code' => 'Wholesale KPI supply 3 · Freya Lind Vividbarn · Vividbarn',
                'next_delivery' => '2026-12-18',
                'preferred' => true,
                'min_order' => 90,
                'contract_until' => '2026-12-18',
                'currency_code' => 'Paris Currency 3'
            ]
        );
        WholesaleKpiSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale KPI supply 4 · Mateo Keller Vividbarn · Vividbarn'],
            [
                'sku_code' => 'Wholesale KPI supply 4 · Mateo Keller Vividbarn · Vividbarn',
                'next_delivery' => '2026-12-19',
                'preferred' => false,
                'min_order' => 5,
                'contract_until' => '2026-12-19',
                'currency_code' => 'Paris Currency 4'
            ]
        );
        WholesaleKpiDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale KPI diary 1 · Clara Lind Vividbarn · Vividbarn'],
            [
                'next_step' => 'Wholesale KPI diary 1 · Clara Lind Vividbarn · Vividbarn',
                'diary_note' => 'Wholesale KPI diary 1 · Clara Lind Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 857.00 EUR. It belongs on the Diary · Vividbarn book and is not reused by another application.',
                'happened_at' => '2026-12-16 08:15:00',
                'entry_body' => 'Wholesale KPI diary 1 · Clara Lind Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 857.00 EUR. It belongs on the Diary · Vividbarn book and is not reused by another application.',
                'severity' => 'info',
                'minutes_spent' => 80
            ]
        );
        WholesaleKpiDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale KPI diary 2 · Soren Keller Vividbarn · Vividbarn'],
            [
                'next_step' => 'Wholesale KPI diary 2 · Soren Keller Vividbarn · Vividbarn',
                'diary_note' => 'Wholesale KPI diary 2 · Soren Keller Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 881.00 EUR. It belongs on the Diary · Vividbarn book and is not reused by another application.',
                'happened_at' => '2026-12-17 09:15:00',
                'entry_body' => 'Wholesale KPI diary 2 · Soren Keller Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 881.00 EUR. It belongs on the Diary · Vividbarn book and is not reused by another application.',
                'severity' => 'watch',
                'minutes_spent' => 85
            ]
        );
        WholesaleKpiDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale KPI diary 3 · Petra Lind Vividbarn · Vividbarn'],
            [
                'next_step' => 'Wholesale KPI diary 3 · Petra Lind Vividbarn · Vividbarn',
                'diary_note' => 'Wholesale KPI diary 3 · Petra Lind Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 905.00 EUR. It belongs on the Diary · Vividbarn book and is not reused by another application.',
                'happened_at' => '2026-12-18 10:15:00',
                'entry_body' => 'Wholesale KPI diary 3 · Petra Lind Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 905.00 EUR. It belongs on the Diary · Vividbarn book and is not reused by another application.',
                'severity' => 'act',
                'minutes_spent' => 90
            ]
        );
        WholesaleKpiDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale KPI diary 4 · Nolan Keller Vividbarn · Vividbarn'],
            [
                'next_step' => 'Wholesale KPI diary 4 · Nolan Keller Vividbarn · Vividbarn',
                'diary_note' => 'Wholesale KPI diary 4 · Nolan Keller Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 929.00 EUR. It belongs on the Diary · Vividbarn book and is not reused by another application.',
                'happened_at' => '2026-12-19 11:15:00',
                'entry_body' => 'Wholesale KPI diary 4 · Nolan Keller Vividbarn · Vividbarn is a wholesale row for Vividbarn in Paris, France. The amount on this row is 929.00 EUR. It belongs on the Diary · Vividbarn book and is not reused by another application.',
                'severity' => 'stop',
                'minutes_spent' => 5
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-kpi-open'],
            [
                'title' => 'How Vividbarn opens Wholesale KPI',
                'excerpt' => 'Paris is where Vividbarn put Wholesale KPI. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Vividbarn in Paris runs Wholesale KPI from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-kpi-monday'],
            [
                'title' => 'Wholesale KPI Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale KPI, then Money · Vividbarn, then Diary · Vividbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
