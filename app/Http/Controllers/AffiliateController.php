<?php

namespace App\Http\Controllers;

use App\Models\Affiliate;
use App\Services\AffiliateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AffiliateController extends Controller
{
    public function landing(): View
    {
        return view('affiliates.landing', [
            'commissionRate' => config('affiliate.commission_rate'),
        ]);
    }

    public function showSignup(): View
    {
        return view('affiliates.signup', [
            'commissionRate' => config('affiliate.commission_rate'),
        ]);
    }

    public function signup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:affiliates,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'instagram' => ['required', 'string', 'max:120'],
            'tiktok' => ['required', 'string', 'max:120'],
        ]);

        Affiliate::query()->create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
            'instagram' => Affiliate::normalizeHandle($validated['instagram']),
            'tiktok' => Affiliate::normalizeHandle($validated['tiktok']),
            'commission_rate' => config('affiliate.commission_rate'),
            'status' => 'pending',
        ]);

        return redirect()
            ->route('affiliates.signup')
            ->with('status', 'Application received. We will review it and email you once approved.');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('affiliate')->check()) {
            return redirect()->route('affiliates.dashboard');
        }

        return view('affiliates.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = strtolower($credentials['email']);

        if (! Auth::guard('affiliate')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Those credentials do not match an affiliate account.'])->onlyInput('email');
        }

        $affiliate = Auth::guard('affiliate')->user();
        if (! $affiliate?->isApproved()) {
            Auth::guard('affiliate')->logout();

            return back()->withErrors(['email' => 'Your application is still pending approval.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('affiliates.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('affiliate')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('affiliates.login');
    }

    public function dashboard(AffiliateService $affiliates): View
    {
        /** @var Affiliate $affiliate */
        $affiliate = Auth::guard('affiliate')->user();
        $referrals = $affiliate->referrals()
            ->latest('occurred_at')
            ->latest('id')
            ->paginate(20);

        return view('affiliates.dashboard', [
            'affiliate' => $affiliate,
            'referrals' => $referrals,
            'earned' => $affiliate->totalEarned(),
            'paid' => $affiliate->totalPaid(),
            'count' => $affiliate->referralCount(),
            'pendingPayout' => round($affiliate->totalEarned() - $affiliate->totalPaid(), 2),
        ]);
    }

    public function showSettings(): View
    {
        return view('affiliates.settings', [
            'affiliate' => Auth::guard('affiliate')->user(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        /** @var Affiliate $affiliate */
        $affiliate = Auth::guard('affiliate')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:affiliates,email,'.$affiliate->id],
            'instagram' => ['required', 'string', 'max:120'],
            'tiktok' => ['required', 'string', 'max:120'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $affiliate->fill([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'instagram' => Affiliate::normalizeHandle($validated['instagram']),
            'tiktok' => Affiliate::normalizeHandle($validated['tiktok']),
        ]);

        if (filled($validated['password'] ?? null)) {
            $affiliate->password = $validated['password'];
        }

        $affiliate->save();

        return back()->with('status', 'Affiliate account updated.');
    }
}
