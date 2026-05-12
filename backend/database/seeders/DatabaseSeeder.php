<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Shipment;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@fabledops.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        $vehicles = Vehicle::factory()->count(12)->create();
        $customers = Customer::factory()->count(30)->create();

        $shipments = Shipment::factory()
            ->count(180)
            ->state(function () use ($customers, $vehicles) {
                return [
                    'customer_id' => $customers->random()->id,
                    'vehicle_id' => $vehicles->random()->id,
                ];
            })
            ->create();

        $invoices = Invoice::factory()
            ->count(120)
            ->state(function () use ($customers, $shipments) {
                $shipment = $shipments->random();
                return [
                    'customer_id' => $shipment->customer_id,
                    'shipment_id' => $shipment->id,
                ];
            })
            ->create();

        foreach ($invoices as $invoice) {
            if ($invoice->status !== 'paid') {
                continue;
            }

            Payment::factory()
                ->state([
                    'invoice_id' => $invoice->id,
                    'amount_cents' => $invoice->total_cents,
                    'paid_on' => $invoice->issued_on->copy()->addDays(random_int(1, 25)),
                ])
                ->create();
        }
    }
}

