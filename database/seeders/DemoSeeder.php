<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Dog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Fictional data for the public portfolio demo. Nobody here is a real
 * person or business. Phones are left blank so no SMS is ever attempted.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Demo Groomer',
            'email' => config('demo.admin_email'),
            'password' => Hash::make(config('demo.password')),
        ]);

        $customer = Customer::create([
            'name' => 'Demo Customer',
            'email' => config('demo.customer_email'),
            'password' => Hash::make(config('demo.password')),
            'phone' => '', // column is required; empty means "no SMS"
        ]);

        Dog::create([
            'customer_id' => $customer->id,
            'name' => 'Biscuit',
            'breed' => 'Cavoodle',
            'size' => 'small',
        ]);

        Dog::create([
            'customer_id' => $customer->id,
            'name' => 'Juno',
            'breed' => 'Labrador',
            'size' => 'large',
        ]);

        $this->call([
            BusinessHoursSeeder::class,
            ServiceSeeder::class,
            TestDataSeeder::class,
            BlogPostSeeder::class,
        ]);

        // Factory customers get fake phone numbers; clear them so the demo never sends SMS.
        Customer::query()->update(['phone' => '']);
    }
}
