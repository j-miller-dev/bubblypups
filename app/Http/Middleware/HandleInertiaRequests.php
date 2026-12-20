<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
                'info' => $request->session()->get('info'),
                'conflicts' => $request->session()->get('conflicts'),
            ],
            'breeds' => config('breeds'),
            'businessPhone' => config('business.phone'),
            'businessPhoneDisplay' => config('business.phone_display'),
            'businessInstagramUrl' => config('business.instagram_url'),
            'bookingWindowWeeks' => (int) Setting::get('booking_window_weeks', 4),
            'demo' => config('demo.enabled') ? [
                'adminEmail' => config('demo.admin_email'),
                'customerEmail' => config('demo.customer_email'),
                'password' => config('demo.password'),
            ] : null,
        ];
    }
}
