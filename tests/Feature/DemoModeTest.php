<?php

use App\Models\Customer;
use App\Models\User;
use Database\Seeders\DemoSeeder;

it('shares no demo details when demo mode is off', function () {
    config(['demo.enabled' => false]);

    $this->get('/customer/login')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->where('demo', null));
});

it('shares the demo accounts when demo mode is on', function () {
    config(['demo.enabled' => true]);

    $this->get('/customer/login')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('demo.customerEmail', config('demo.customer_email'))
            ->where('demo.adminEmail', config('demo.admin_email'))
        );
});

it('seeds demo accounts that can log in and never have phone numbers', function () {
    $this->seed(DemoSeeder::class);

    expect(User::where('email', config('demo.admin_email'))->exists())->toBeTrue();

    $customer = Customer::where('email', config('demo.customer_email'))->firstOrFail();
    expect($customer->dogs()->count())->toBe(2);
    expect(Customer::where('phone', '!=', '')->count())->toBe(0);

    $this->post('/customer/login', [
        'email' => config('demo.customer_email'),
        'password' => config('demo.password'),
    ])->assertRedirect();

    $this->assertAuthenticatedAs($customer, 'customer');
});
