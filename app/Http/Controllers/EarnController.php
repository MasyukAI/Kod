<?php

namespace App\Http\Controllers;

use App\Models\Earner;
use App\Models\EarnPlan;
use App\Models\EarnPlanKoder;
use App\Models\EarnReferral;
use App\Models\Kod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cookie;

class EarnController extends Controller
{
    public function show($kodName)
    {
        $kod = Kod::where('kod_name', $kodName)->firstOrFail();
        $planKoder = Earner::where('kod_id', $kod->id)
            ->orWhere('user_id', $kod->user_id)
            ->with('plan')
            ->firstOrFail();
        $plan = $planKoder->plan;

        $cookieData = Cookie::has('earn_referral') ? json_decode(Cookie::get('earn_referral'), true) : [];
        $maxExpiryMinutes = $plan->cookie_expiry_days * 24 * 60;

        if (empty($cookieData['first_touch']) || $this->isExpired($cookieData['first_touch'])) {
            $cookieData['first_touch'] = [
                'kod_id' => $kod->id,
                'plan_id' => $plan->id,
                'timestamp' => now()->toIso8601String(),
            ];
        } else {
            $firstPlan = EarnPlan::find($cookieData['first_touch']['plan_id']);
            $maxExpiryMinutes = max($maxExpiryMinutes, $firstPlan->cookie_expiry_days * 24 * 60);
        }

        $cookieData['last_touch'] = [
            'kod_id' => $kod->id,
            'plan_id' => $plan->id,
            'timestamp' => now()->toIso8601String(),
        ];

        return response()->view('kod.show', compact('kod'))
            ->cookie('earn_referral', json_encode($cookieData), $maxExpiryMinutes);
    }

    private function isExpired($touch)
    {
        $plan = EarnPlan::find($touch['plan_id']);
        $touchTime = Carbon::parse($touch['timestamp']);
        return $touchTime->diffInDays(now()) > $plan->cookie_expiry_days;
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        $cookieData = Cookie::has('earn_referral') ? json_decode(Cookie::get('earn_referral'), true) : [];
        $firstTouch = $cookieData['first_touch'] ?? null;
        $lastTouch = $cookieData['last_touch'] ?? null;

        if ($lastTouch) {
            $plan = EarnPlan::find($lastTouch['plan_id']);
            $attributionKodId = ($plan->attribution_model === 'first_touch' && $firstTouch && !$this->isExpired($firstTouch))
                ? $firstTouch['kod_id']
                : $lastTouch['kod_id'];

            EarnReferral::create([
                'referrer_kod_id' => $attributionKodId,
                'referred_user_id' => $user->id,
                'first_touch_kod_id' => $firstTouch['kod_id'] ?? null,
                'first_touch_at' => $firstTouch['timestamp'] ?? null,
                'last_touch_kod_id' => $lastTouch['kod_id'] ?? null,
                'last_touch_at' => $lastTouch['timestamp'] ?? null,
                'status' => 'approved',
                'converted_at' => now(),
            ]);
        }

        // Log the user in or redirect
        return redirect('/dashboard');
    }
}
