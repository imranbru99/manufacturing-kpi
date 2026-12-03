<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ManufacturingKpiRecord;
use App\Models\ManufacturingKpiParty;
use App\Models\ManufacturingKpiCash;
use App\Models\ManufacturingKpiCrew;
use App\Models\ManufacturingKpiSupply;
use App\Models\ManufacturingKpiDiary;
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
                'name' => 'Quarryhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000193',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@manufacturing-kpi.test'],
            [
                'name' => 'Mateo Ibarra Quarryhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000001931',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@manufacturing-kpi.test'],
            [
                'name' => 'Sofia Fernandes Quarryhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000001932',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarryhouse',
            'legal_name' => 'Quarryhouse Manufacturing KPI',
            'tagline' => 'Manufacturing KPI in Sao Paulo',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '293 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000193',
            'company_email' => 'hello@manufacturing-kpi.test',
            'whatsapp' => '5500000193',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'QUAR-0193',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ManufacturingKpiRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing KPI record 1 · Mateo Ibarra Quarryhouse · Quarryhouse'],
            [
                'work_order_no' => 'Manufacturing KPI record 1 · Mateo Ibarra Quarryhouse · Quarryhouse',
                'batch_code' => 'Sao Paulo Batch 1',
                'qty_good' => 15,
                'reference_code' => 'Sao Paulo Reference 1',
                'location_name' => 'Mateo Ibarra Quarryhouse',
                'quantity_count' => 15
            ]
        );
        ManufacturingKpiRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing KPI record 2 · Sofia Fernandes Quarryhouse · Quarryhouse'],
            [
                'work_order_no' => 'Manufacturing KPI record 2 · Sofia Fernandes Quarryhouse · Quarryhouse',
                'batch_code' => 'Sao Paulo Batch 2',
                'qty_good' => 20,
                'reference_code' => 'Sao Paulo Reference 2',
                'location_name' => 'Sofia Fernandes Quarryhouse',
                'quantity_count' => 20
            ]
        );
        ManufacturingKpiRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing KPI record 3 · Camila Ibarra Quarryhouse · Quarryhouse'],
            [
                'work_order_no' => 'Manufacturing KPI record 3 · Camila Ibarra Quarryhouse · Quarryhouse',
                'batch_code' => 'Sao Paulo Batch 3',
                'qty_good' => 25,
                'reference_code' => 'Sao Paulo Reference 3',
                'location_name' => 'Camila Ibarra Quarryhouse',
                'quantity_count' => 25
            ]
        );
        ManufacturingKpiRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing KPI record 4 · Andre Fernandes Quarryhouse · Quarryhouse'],
            [
                'work_order_no' => 'Manufacturing KPI record 4 · Andre Fernandes Quarryhouse · Quarryhouse',
                'batch_code' => 'Sao Paulo Batch 4',
                'qty_good' => 30,
                'reference_code' => 'Sao Paulo Reference 4',
                'location_name' => 'Andre Fernandes Quarryhouse',
                'quantity_count' => 30
            ]
        );
        ManufacturingKpiParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing KPI party 1 · Lucia Ibarra Quarryhouse · Quarryhouse'],
            [
                'account_name' => 'Manufacturing KPI party 1 · Lucia Ibarra Quarryhouse · Quarryhouse',
                'contact_name' => 'Lucia Ibarra Quarryhouse',
                'city_name' => 'Lucia Ibarra Quarryhouse',
                'owner_name' => 'Lucia Ibarra Quarryhouse',
                'priority_band' => 'low',
                'tax_amount' => 3718.00
            ]
        );
        ManufacturingKpiParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing KPI party 2 · Diego Fernandes Quarryhouse · Quarryhouse'],
            [
                'account_name' => 'Manufacturing KPI party 2 · Diego Fernandes Quarryhouse · Quarryhouse',
                'contact_name' => 'Diego Fernandes Quarryhouse',
                'city_name' => 'Diego Fernandes Quarryhouse',
                'owner_name' => 'Diego Fernandes Quarryhouse',
                'priority_band' => 'normal',
                'tax_amount' => 3742.00
            ]
        );
        ManufacturingKpiParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing KPI party 3 · Valentina Ibarra Quarryhouse · Quarryhouse'],
            [
                'account_name' => 'Manufacturing KPI party 3 · Valentina Ibarra Quarryhouse · Quarryhouse',
                'contact_name' => 'Valentina Ibarra Quarryhouse',
                'city_name' => 'Valentina Ibarra Quarryhouse',
                'owner_name' => 'Valentina Ibarra Quarryhouse',
                'priority_band' => 'high',
                'tax_amount' => 3766.00
            ]
        );
        ManufacturingKpiParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing KPI party 4 · Noah Fernandes Quarryhouse · Quarryhouse'],
            [
                'account_name' => 'Manufacturing KPI party 4 · Noah Fernandes Quarryhouse · Quarryhouse',
                'contact_name' => 'Noah Fernandes Quarryhouse',
                'city_name' => 'Noah Fernandes Quarryhouse',
                'owner_name' => 'Noah Fernandes Quarryhouse',
                'priority_band' => 'urgent',
                'tax_amount' => 3790.00
            ]
        );
        ManufacturingKpiCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing KPI cash 1 · Isabella Ibarra Quarryhouse · Quarryhouse'],
            [
                'payer_name' => 'Manufacturing KPI cash 1 · Isabella Ibarra Quarryhouse · Quarryhouse',
                'issued_on' => '2026-12-05',
                'paid_amount' => 3729.00,
                'method_name' => 'cash',
                'receipt_sent' => true,
                'currency_code' => 'Sao Paulo Currency 1'
            ]
        );
        ManufacturingKpiCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing KPI cash 2 · Leo Fernandes Quarryhouse · Quarryhouse'],
            [
                'payer_name' => 'Manufacturing KPI cash 2 · Leo Fernandes Quarryhouse · Quarryhouse',
                'issued_on' => '2026-12-06',
                'paid_amount' => 3753.00,
                'method_name' => 'card',
                'receipt_sent' => false,
                'currency_code' => 'Sao Paulo Currency 2'
            ]
        );
        ManufacturingKpiCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing KPI cash 3 · Maya Ibarra Quarryhouse · Quarryhouse'],
            [
                'payer_name' => 'Manufacturing KPI cash 3 · Maya Ibarra Quarryhouse · Quarryhouse',
                'issued_on' => '2026-12-07',
                'paid_amount' => 3777.00,
                'method_name' => 'transfer',
                'receipt_sent' => true,
                'currency_code' => 'Sao Paulo Currency 3'
            ]
        );
        ManufacturingKpiCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing KPI cash 4 · Owen Fernandes Quarryhouse · Quarryhouse'],
            [
                'payer_name' => 'Manufacturing KPI cash 4 · Owen Fernandes Quarryhouse · Quarryhouse',
                'issued_on' => '2026-12-08',
                'paid_amount' => 3801.00,
                'method_name' => 'credit',
                'receipt_sent' => false,
                'currency_code' => 'Sao Paulo Currency 4'
            ]
        );
        ManufacturingKpiCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing KPI crew 1 · Mateo Ibarra Quarryhouse · Quarryhouse'],
            [
                'role_title' => 'Manufacturing KPI crew 1 · Mateo Ibarra Quarryhouse · Quarryhouse',
                'shift_name' => 'open',
                'station_name' => 'Mateo Ibarra Quarryhouse',
                'skill_name' => 'Mateo Ibarra Quarryhouse',
                'badge_code' => 'Sao Paulo Badge 1',
                'crew_note' => 'Manufacturing KPI crew 1 · Mateo Ibarra Quarryhouse · Quarryhouse is a manufacturing row for Quarryhouse in Sao Paulo, Brazil. The amount on this row is 3740.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.'
            ]
        );
        ManufacturingKpiCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing KPI crew 2 · Sofia Fernandes Quarryhouse · Quarryhouse'],
            [
                'role_title' => 'Manufacturing KPI crew 2 · Sofia Fernandes Quarryhouse · Quarryhouse',
                'shift_name' => 'mid',
                'station_name' => 'Sofia Fernandes Quarryhouse',
                'skill_name' => 'Sofia Fernandes Quarryhouse',
                'badge_code' => 'Sao Paulo Badge 2',
                'crew_note' => 'Manufacturing KPI crew 2 · Sofia Fernandes Quarryhouse · Quarryhouse is a manufacturing row for Quarryhouse in Sao Paulo, Brazil. The amount on this row is 3764.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.'
            ]
        );
        ManufacturingKpiCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing KPI crew 3 · Camila Ibarra Quarryhouse · Quarryhouse'],
            [
                'role_title' => 'Manufacturing KPI crew 3 · Camila Ibarra Quarryhouse · Quarryhouse',
                'shift_name' => 'close',
                'station_name' => 'Camila Ibarra Quarryhouse',
                'skill_name' => 'Camila Ibarra Quarryhouse',
                'badge_code' => 'Sao Paulo Badge 3',
                'crew_note' => 'Manufacturing KPI crew 3 · Camila Ibarra Quarryhouse · Quarryhouse is a manufacturing row for Quarryhouse in Sao Paulo, Brazil. The amount on this row is 3788.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.'
            ]
        );
        ManufacturingKpiCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing KPI crew 4 · Andre Fernandes Quarryhouse · Quarryhouse'],
            [
                'role_title' => 'Manufacturing KPI crew 4 · Andre Fernandes Quarryhouse · Quarryhouse',
                'shift_name' => 'night',
                'station_name' => 'Andre Fernandes Quarryhouse',
                'skill_name' => 'Andre Fernandes Quarryhouse',
                'badge_code' => 'Sao Paulo Badge 4',
                'crew_note' => 'Manufacturing KPI crew 4 · Andre Fernandes Quarryhouse · Quarryhouse is a manufacturing row for Quarryhouse in Sao Paulo, Brazil. The amount on this row is 3812.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.'
            ]
        );
        ManufacturingKpiSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing KPI supply 1 · Lucia Ibarra Quarryhouse · Quarryhouse'],
            [
                'item_name' => 'Manufacturing KPI supply 1 · Lucia Ibarra Quarryhouse · Quarryhouse',
                'pack_qty' => 15,
                'last_cost' => 3751.00,
                'next_delivery' => '2026-12-05',
                'contract_until' => '2026-12-05',
                'currency_code' => 'Sao Paulo Currency 1'
            ]
        );
        ManufacturingKpiSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing KPI supply 2 · Diego Fernandes Quarryhouse · Quarryhouse'],
            [
                'item_name' => 'Manufacturing KPI supply 2 · Diego Fernandes Quarryhouse · Quarryhouse',
                'pack_qty' => 20,
                'last_cost' => 3775.00,
                'next_delivery' => '2026-12-06',
                'contract_until' => '2026-12-06',
                'currency_code' => 'Sao Paulo Currency 2'
            ]
        );
        ManufacturingKpiSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing KPI supply 3 · Valentina Ibarra Quarryhouse · Quarryhouse'],
            [
                'item_name' => 'Manufacturing KPI supply 3 · Valentina Ibarra Quarryhouse · Quarryhouse',
                'pack_qty' => 25,
                'last_cost' => 3799.00,
                'next_delivery' => '2026-12-07',
                'contract_until' => '2026-12-07',
                'currency_code' => 'Sao Paulo Currency 3'
            ]
        );
        ManufacturingKpiSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing KPI supply 4 · Noah Fernandes Quarryhouse · Quarryhouse'],
            [
                'item_name' => 'Manufacturing KPI supply 4 · Noah Fernandes Quarryhouse · Quarryhouse',
                'pack_qty' => 30,
                'last_cost' => 3823.00,
                'next_delivery' => '2026-12-08',
                'contract_until' => '2026-12-08',
                'currency_code' => 'Sao Paulo Currency 4'
            ]
        );
        ManufacturingKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing KPI diary 1 · Isabella Ibarra Quarryhouse · Quarryhouse'],
            [
                'owner_name' => 'Manufacturing KPI diary 1 · Isabella Ibarra Quarryhouse · Quarryhouse',
                'follow_up_on' => '2026-12-05',
                'entry_body' => 'Manufacturing KPI diary 1 · Isabella Ibarra Quarryhouse · Quarryhouse is a manufacturing row for Quarryhouse in Sao Paulo, Brazil. The amount on this row is 3762.00 BRL. It belongs on the Diary · Quarryhouse book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Isabella Ibarra Quarryhouse',
                'happened_on' => '2026-12-05'
            ]
        );
        ManufacturingKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing KPI diary 2 · Leo Fernandes Quarryhouse · Quarryhouse'],
            [
                'owner_name' => 'Manufacturing KPI diary 2 · Leo Fernandes Quarryhouse · Quarryhouse',
                'follow_up_on' => '2026-12-06',
                'entry_body' => 'Manufacturing KPI diary 2 · Leo Fernandes Quarryhouse · Quarryhouse is a manufacturing row for Quarryhouse in Sao Paulo, Brazil. The amount on this row is 3786.00 BRL. It belongs on the Diary · Quarryhouse book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Leo Fernandes Quarryhouse',
                'happened_on' => '2026-12-06'
            ]
        );
        ManufacturingKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing KPI diary 3 · Maya Ibarra Quarryhouse · Quarryhouse'],
            [
                'owner_name' => 'Manufacturing KPI diary 3 · Maya Ibarra Quarryhouse · Quarryhouse',
                'follow_up_on' => '2026-12-07',
                'entry_body' => 'Manufacturing KPI diary 3 · Maya Ibarra Quarryhouse · Quarryhouse is a manufacturing row for Quarryhouse in Sao Paulo, Brazil. The amount on this row is 3810.00 BRL. It belongs on the Diary · Quarryhouse book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Maya Ibarra Quarryhouse',
                'happened_on' => '2026-12-07'
            ]
        );
        ManufacturingKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing KPI diary 4 · Owen Fernandes Quarryhouse · Quarryhouse'],
            [
                'owner_name' => 'Manufacturing KPI diary 4 · Owen Fernandes Quarryhouse · Quarryhouse',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'Manufacturing KPI diary 4 · Owen Fernandes Quarryhouse · Quarryhouse is a manufacturing row for Quarryhouse in Sao Paulo, Brazil. The amount on this row is 3834.00 BRL. It belongs on the Diary · Quarryhouse book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Owen Fernandes Quarryhouse',
                'happened_on' => '2026-12-08'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'manufacturing-kpi-open'],
            [
                'title' => 'How Quarryhouse opens Manufacturing KPI',
                'excerpt' => 'Manufacturing KPI is the operating desk Quarryhouse uses in Sao Paulo for manufacturing work: customers, stock, money, and the people on the plant.',
                'body' => 'Quarryhouse in Sao Paulo runs Manufacturing KPI from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'manufacturing-kpi-monday'],
            [
                'title' => 'Manufacturing KPI Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Manufacturing KPI, then Money · Quarryhouse, then Diary · Quarryhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
