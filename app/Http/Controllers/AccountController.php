<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(private CartService $carts) {}

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('account.dashboard');
        }

        return view('account.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = strtolower($credentials['email']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Those credentials do not match our records.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $this->carts->claimForUser((int) Auth::id());
        $this->claimGuestOrders(Auth::user());

        return redirect()->intended(route('account.dashboard'));
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('account.dashboard');
        }

        return view('account.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
            'is_admin' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->carts->claimForUser($user->id);
        $this->claimGuestOrders($user);

        return redirect()
            ->route('account.dashboard')
            ->with('status', 'Welcome — your account is ready.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function dashboard(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $orders = $user->orders()
            ->withCount('items')
            ->latest()
            ->paginate(12);

        return view('account.dashboard', [
            'user' => $user,
            'orders' => $orders,
        ]);
    }

    public function showOrder(Order $order): View|RedirectResponse
    {
        abort_unless($order->user_id === Auth::id(), 404);

        $order->load('items');

        return view('account.order', [
            'order' => $order,
        ]);
    }

    public function showProfile(): View
    {
        return view('account.profile', [
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:40'],
            'shipping_line1' => ['nullable', 'string', 'max:255'],
            'shipping_line2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['nullable', 'string', 'max:120'],
            'shipping_county' => ['nullable', 'string', 'max:120'],
            'shipping_postcode' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'phone' => $validated['phone'] ?? null,
            'shipping_line1' => $validated['shipping_line1'] ?? null,
            'shipping_line2' => $validated['shipping_line2'] ?? null,
            'shipping_city' => $validated['shipping_city'] ?? null,
            'shipping_county' => $validated['shipping_county'] ?? null,
            'shipping_postcode' => isset($validated['shipping_postcode'])
                ? strtoupper($validated['shipping_postcode'])
                : null,
        ]);

        if (filled($validated['password'] ?? null)) {
            $user->password = $validated['password'];
        }

        $user->save();

        return back()->with('status', 'Account details saved.');
    }

    protected function claimGuestOrders(User $user): void
    {
        Order::query()
            ->whereNull('user_id')
            ->where('email', strtolower($user->email))
            ->update(['user_id' => $user->id]);
    }
}
