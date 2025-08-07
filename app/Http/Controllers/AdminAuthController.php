<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    /**
     * Admin credentials for authentication
     */
    private static $adminCredentials = [
        [
            'email' => 'admin@techcorp.com',
            'password' => 'admin123',
            'name' => 'System Administrator',
            'role' => 'Super Admin'
        ],
        [
            'email' => 'manager@techcorp.com',
            'password' => 'manager123',
            'name' => 'Project Manager',
            'role' => 'Manager'
        ],
        [
            'email' => 'supervisor@techcorp.com',
            'password' => 'supervisor123',
            'name' => 'Team Supervisor',
            'role' => 'Supervisor'
        ]
    ];

    /**
     * Show admin login form
     */
    public function showLogin(): View
    {
        // Redirect if already logged in
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login', [
            'credentials' => self::$adminCredentials
        ]);
    }

    /**
     * Handle admin login
     */
    public function login(Request $request): RedirectResponse
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Check credentials
        foreach (self::$adminCredentials as $admin) {
            if ($admin['email'] === $email && $admin['password'] === $password) {
                // Set admin session
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $admin
                ]);

                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $admin['name'] . '!');
            }
        }

        return back()->withErrors(['login' => 'Invalid credentials. Please check your email and password.']);
    }

    /**
     * Handle admin logout
     */
    public function logout(): RedirectResponse
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        session()->flush();

        return redirect()->route('admin.login')->with('success', 'You have been logged out successfully.');
    }
}