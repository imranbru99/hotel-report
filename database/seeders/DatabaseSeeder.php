<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelReportRecord;
use App\Models\HotelReportParty;
use App\Models\HotelReportCash;
use App\Models\HotelReportCrew;
use App\Models\HotelReportSupply;
use App\Models\HotelReportDiary;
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
                'name' => 'Primemill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4900000567',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-report.test'],
            [
                'name' => 'Elena Vogel Primemill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+49000005671',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-report.test'],
            [
                'name' => 'Jonas Novak Primemill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+49000005672',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primemill',
            'legal_name' => 'Primemill Hotel Report',
            'tagline' => 'Hotel Report in Berlin',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Germany',
            'city' => 'Berlin',
            'currency' => 'EUR',
            'address' => '667 Friedrichstrasse, Berlin, Germany',
            'timezone' => 'Europe/Berlin',
            'locale' => 'de_DE',
            'company_phone' => '+4900000567',
            'company_email' => 'hello@hotel-report.test',
            'whatsapp' => '4900000567',
            'service_area' => 'Berlin, Germany',
            'tax_name' => 'MwSt',
            'tax_rate' => '19',
            'invoice_prefix' => 'PRIM-0567',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelReportRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Report record 1 · Elena Vogel Primemill · Primemill'],
            [
                'folio_no' => 'Hotel Report record 1 · Elena Vogel Primemill · Primemill',
                'room_code' => 'Berlin Room 1',
                'checked_in' => true,
                'due_on' => '2026-12-01',
                'handler_name' => 'Elena Vogel Primemill',
                'tax_amount' => 1213.00
            ]
        );
        HotelReportRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Report record 2 · Jonas Novak Primemill · Primemill'],
            [
                'folio_no' => 'Hotel Report record 2 · Jonas Novak Primemill · Primemill',
                'room_code' => 'Berlin Room 2',
                'checked_in' => false,
                'due_on' => '2026-12-02',
                'handler_name' => 'Jonas Novak Primemill',
                'tax_amount' => 1237.00
            ]
        );
        HotelReportRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Report record 3 · Ines Vogel Primemill · Primemill'],
            [
                'folio_no' => 'Hotel Report record 3 · Ines Vogel Primemill · Primemill',
                'room_code' => 'Berlin Room 3',
                'checked_in' => true,
                'due_on' => '2026-12-03',
                'handler_name' => 'Ines Vogel Primemill',
                'tax_amount' => 1261.00
            ]
        );
        HotelReportRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Report record 4 · Hugo Novak Primemill · Primemill'],
            [
                'folio_no' => 'Hotel Report record 4 · Hugo Novak Primemill · Primemill',
                'room_code' => 'Berlin Room 4',
                'checked_in' => false,
                'due_on' => '2026-12-04',
                'handler_name' => 'Hugo Novak Primemill',
                'tax_amount' => 1285.00
            ]
        );
        HotelReportParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Report party 1 · Greta Vogel Primemill · Primemill'],
            [
                'guest_name' => 'Hotel Report party 1 · Greta Vogel Primemill · Primemill',
                'folio_no' => 'Berlin Folio 1',
                'nights' => 29,
                'due_on' => '2026-12-01',
                'channel_name' => 'Greta Vogel Primemill',
                'money_amount' => 1224.00
            ]
        );
        HotelReportParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Report party 2 · Luca Novak Primemill · Primemill'],
            [
                'guest_name' => 'Hotel Report party 2 · Luca Novak Primemill · Primemill',
                'folio_no' => 'Berlin Folio 2',
                'nights' => 34,
                'due_on' => '2026-12-02',
                'channel_name' => 'Luca Novak Primemill',
                'money_amount' => 1248.00
            ]
        );
        HotelReportParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Report party 3 · Freya Vogel Primemill · Primemill'],
            [
                'guest_name' => 'Hotel Report party 3 · Freya Vogel Primemill · Primemill',
                'folio_no' => 'Berlin Folio 3',
                'nights' => 39,
                'due_on' => '2026-12-03',
                'channel_name' => 'Freya Vogel Primemill',
                'money_amount' => 1272.00
            ]
        );
        HotelReportParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Report party 4 · Mateo Novak Primemill · Primemill'],
            [
                'guest_name' => 'Hotel Report party 4 · Mateo Novak Primemill · Primemill',
                'folio_no' => 'Berlin Folio 4',
                'nights' => 44,
                'due_on' => '2026-12-04',
                'channel_name' => 'Mateo Novak Primemill',
                'money_amount' => 1296.00
            ]
        );
        HotelReportCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Report cash 1 · Clara Vogel Primemill · Primemill'],
            [
                'money_title' => 'Hotel Report cash 1 · Clara Vogel Primemill · Primemill',
                'due_on' => '2026-12-01',
                'net_amount' => 1235.00,
                'receipt_sent' => true,
                'approved_flag' => true,
                'money_note' => 'Hotel Report cash 1 · Clara Vogel Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1235.00 EUR. It belongs on the Money · Primemill book and is not reused by another application.'
            ]
        );
        HotelReportCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Report cash 2 · Soren Novak Primemill · Primemill'],
            [
                'money_title' => 'Hotel Report cash 2 · Soren Novak Primemill · Primemill',
                'due_on' => '2026-12-02',
                'net_amount' => 1259.00,
                'receipt_sent' => false,
                'approved_flag' => false,
                'money_note' => 'Hotel Report cash 2 · Soren Novak Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1259.00 EUR. It belongs on the Money · Primemill book and is not reused by another application.'
            ]
        );
        HotelReportCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Report cash 3 · Petra Vogel Primemill · Primemill'],
            [
                'money_title' => 'Hotel Report cash 3 · Petra Vogel Primemill · Primemill',
                'due_on' => '2026-12-03',
                'net_amount' => 1283.00,
                'receipt_sent' => true,
                'approved_flag' => true,
                'money_note' => 'Hotel Report cash 3 · Petra Vogel Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1283.00 EUR. It belongs on the Money · Primemill book and is not reused by another application.'
            ]
        );
        HotelReportCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Report cash 4 · Nolan Novak Primemill · Primemill'],
            [
                'money_title' => 'Hotel Report cash 4 · Nolan Novak Primemill · Primemill',
                'due_on' => '2026-12-04',
                'net_amount' => 1307.00,
                'receipt_sent' => false,
                'approved_flag' => false,
                'money_note' => 'Hotel Report cash 4 · Nolan Novak Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1307.00 EUR. It belongs on the Money · Primemill book and is not reused by another application.'
            ]
        );
        HotelReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Report crew 1 · Elena Vogel Primemill · Primemill'],
            [
                'crew_name' => 'Hotel Report crew 1 · Elena Vogel Primemill · Primemill',
                'hourly_rate' => 1246.00,
                'hours_week' => 29,
                'active_crew' => true,
                'station_name' => 'Elena Vogel Primemill',
                'language_name' => 'Elena Vogel Primemill'
            ]
        );
        HotelReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Report crew 2 · Jonas Novak Primemill · Primemill'],
            [
                'crew_name' => 'Hotel Report crew 2 · Jonas Novak Primemill · Primemill',
                'hourly_rate' => 1270.00,
                'hours_week' => 34,
                'active_crew' => false,
                'station_name' => 'Jonas Novak Primemill',
                'language_name' => 'Jonas Novak Primemill'
            ]
        );
        HotelReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Report crew 3 · Ines Vogel Primemill · Primemill'],
            [
                'crew_name' => 'Hotel Report crew 3 · Ines Vogel Primemill · Primemill',
                'hourly_rate' => 1294.00,
                'hours_week' => 39,
                'active_crew' => true,
                'station_name' => 'Ines Vogel Primemill',
                'language_name' => 'Ines Vogel Primemill'
            ]
        );
        HotelReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Report crew 4 · Hugo Novak Primemill · Primemill'],
            [
                'crew_name' => 'Hotel Report crew 4 · Hugo Novak Primemill · Primemill',
                'hourly_rate' => 1318.00,
                'hours_week' => 44,
                'active_crew' => false,
                'station_name' => 'Hugo Novak Primemill',
                'language_name' => 'Hugo Novak Primemill'
            ]
        );
        HotelReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Report supply 1 · Greta Vogel Primemill · Primemill'],
            [
                'supplier_name' => 'Hotel Report supply 1 · Greta Vogel Primemill · Primemill',
                'pack_qty' => 29,
                'preferred' => true,
                'warehouse_name' => 'Greta Vogel Primemill',
                'supply_note' => 'Hotel Report supply 1 · Greta Vogel Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1257.00 EUR. It belongs on the Suppliers · Hotel Report book and is not reused by another application.',
                'currency_code' => 'Berlin Currency 1'
            ]
        );
        HotelReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Report supply 2 · Luca Novak Primemill · Primemill'],
            [
                'supplier_name' => 'Hotel Report supply 2 · Luca Novak Primemill · Primemill',
                'pack_qty' => 34,
                'preferred' => false,
                'warehouse_name' => 'Luca Novak Primemill',
                'supply_note' => 'Hotel Report supply 2 · Luca Novak Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1281.00 EUR. It belongs on the Suppliers · Hotel Report book and is not reused by another application.',
                'currency_code' => 'Berlin Currency 2'
            ]
        );
        HotelReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Report supply 3 · Freya Vogel Primemill · Primemill'],
            [
                'supplier_name' => 'Hotel Report supply 3 · Freya Vogel Primemill · Primemill',
                'pack_qty' => 39,
                'preferred' => true,
                'warehouse_name' => 'Freya Vogel Primemill',
                'supply_note' => 'Hotel Report supply 3 · Freya Vogel Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1305.00 EUR. It belongs on the Suppliers · Hotel Report book and is not reused by another application.',
                'currency_code' => 'Berlin Currency 3'
            ]
        );
        HotelReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Report supply 4 · Mateo Novak Primemill · Primemill'],
            [
                'supplier_name' => 'Hotel Report supply 4 · Mateo Novak Primemill · Primemill',
                'pack_qty' => 44,
                'preferred' => false,
                'warehouse_name' => 'Mateo Novak Primemill',
                'supply_note' => 'Hotel Report supply 4 · Mateo Novak Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1329.00 EUR. It belongs on the Suppliers · Hotel Report book and is not reused by another application.',
                'currency_code' => 'Berlin Currency 4'
            ]
        );
        HotelReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Report diary 1 · Clara Vogel Primemill · Primemill'],
            [
                'entry_title' => 'Hotel Report diary 1 · Clara Vogel Primemill · Primemill',
                'location_name' => 'Clara Vogel Primemill',
                'follow_up_on' => '2026-12-01',
                'entry_body' => 'Hotel Report diary 1 · Clara Vogel Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1268.00 EUR. It belongs on the Diary · Primemill book and is not reused by another application.',
                'cost_impact' => 1268.00,
                'public_flag' => true
            ]
        );
        HotelReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Report diary 2 · Soren Novak Primemill · Primemill'],
            [
                'entry_title' => 'Hotel Report diary 2 · Soren Novak Primemill · Primemill',
                'location_name' => 'Soren Novak Primemill',
                'follow_up_on' => '2026-12-02',
                'entry_body' => 'Hotel Report diary 2 · Soren Novak Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1292.00 EUR. It belongs on the Diary · Primemill book and is not reused by another application.',
                'cost_impact' => 1292.00,
                'public_flag' => false
            ]
        );
        HotelReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Report diary 3 · Petra Vogel Primemill · Primemill'],
            [
                'entry_title' => 'Hotel Report diary 3 · Petra Vogel Primemill · Primemill',
                'location_name' => 'Petra Vogel Primemill',
                'follow_up_on' => '2026-12-03',
                'entry_body' => 'Hotel Report diary 3 · Petra Vogel Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1316.00 EUR. It belongs on the Diary · Primemill book and is not reused by another application.',
                'cost_impact' => 1316.00,
                'public_flag' => true
            ]
        );
        HotelReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Report diary 4 · Nolan Novak Primemill · Primemill'],
            [
                'entry_title' => 'Hotel Report diary 4 · Nolan Novak Primemill · Primemill',
                'location_name' => 'Nolan Novak Primemill',
                'follow_up_on' => '2026-12-04',
                'entry_body' => 'Hotel Report diary 4 · Nolan Novak Primemill · Primemill is a hospitality row for Primemill in Berlin, Germany. The amount on this row is 1340.00 EUR. It belongs on the Diary · Primemill book and is not reused by another application.',
                'cost_impact' => 1340.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-report-open'],
            [
                'title' => 'How Primemill opens Hotel Report',
                'excerpt' => 'Primemill\'s Hotel Report is the hospitality record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Primemill in Berlin runs Hotel Report from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-report-monday'],
            [
                'title' => 'Hotel Report Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Hotel Report, then Money · Primemill, then Diary · Primemill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
