<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ===========================
// MEDICOVA ROUTES
// ===========================

// Landing Page
Route::get('/', function () {
    return view('pages.landing');
})->name('landing');

Route::get('/login', function () {
    if (session('dummy_auth_logged_in')) {
        return session('dummy_role') === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }

    return view('pages.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $roles = [
        'user@medicova.com' => 'user',
        'admin@medicova.com' => 'admin',
    ];

    if (! array_key_exists($credentials['email'], $roles) || $credentials['password'] !== '12345678') {
        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    $role = $roles[$credentials['email']];

    $request->session()->regenerate();
    $request->session()->put('dummy_auth_logged_in', true);
    $request->session()->put('dummy_auth_email', $credentials['email']);
    $request->session()->put('dummy_role', $role);

    return $role === 'admin'
        ? redirect()->intended(route('admin.dashboard'))
        : redirect()->intended(route('dashboard'));
})->name('login.submit');

Route::get('/logout', function (Request $request) {
    $request->session()->forget(['dummy_auth_logged_in', 'dummy_auth_email', 'dummy_role']);
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

// Insurance Catalog
Route::get('/insurance', function () {
    return view('pages.insurance');
})->name('insurance');

// Insurance Detail
Route::get('/insurance/{id}', function ($id) {
    return view('pages.insurance-detail', ['id' => $id]);
})->name('insurance.detail');

// Articles Archive
Route::get('/articles', function () {
    return view('pages.articles');
})->name('articles');

// Article Detail
Route::get('/articles/{slug}', function ($slug) {
    return view('pages.article-detail', ['slug' => $slug]);
})->name('article.detail');

Route::redirect('/transaction-history', '/transactions');

Route::middleware('dummy.auth:user,admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('pages.dashboard');
    })->name('dashboard');

    // AI Assistant
    Route::get('/ai-assistant', function () {
        return view('pages.ai-assistant');
    })->name('ai-assistant');

    // Transaction & Claim History
    Route::get('/transactions', function () {
        return view('pages.transaction-history');
    })->name('transaction-history');

    // Cart / Selected Plan
    Route::get('/cart', function () {
        return view('pages.cart');
    })->name('cart');

    // Payment
    Route::get('/payment', function () {
        return view('pages.payment');
    })->name('payment');
});

Route::middleware('dummy.auth:admin')->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('pages.admin-dashboard');
    })->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/articles', function () {
            return view('pages.admin-articles');
        })->name('articles');

        Route::get('/products', function () {
            return view('pages.admin-products');
        })->name('products');

        Route::get('/users', function () {
            return view('pages.admin-users');
        })->name('users');

        Route::get('/transactions', function () {
            return view('pages.admin-transactions');
        })->name('transactions');
    });
});