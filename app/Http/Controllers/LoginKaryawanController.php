<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;

class LoginKaryawanController extends Controller
{
    public function showLoginForm()
    {
        return view('login_karyawan');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'employee_id' => 'required|string',
            'pin' => 'required|string',
        ]);

        if (Auth::guard('employee')->attempt(['employee_id' => $credentials['employee_id'], 'password' => $credentials['pin']])) {
            $employee = Auth::guard('employee')->user();
            Auth::guard('employee')->login($employee);
            $request->session()->regenerate();

            if ($request->wantsJson()) {
                $token = $employee->createToken('employee-token')->plainTextToken;
                return response()->json([
                    'success' => true,
                    'data' => [
                        'employee' => $employee,
                        'token' => $token
                    ],
                    'message' => 'Login successful'
                ]);
            }

            return redirect('/validasi-data-diri');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'The provided credentials do not match our records.'
            ], 401);
        }

        return back()->withErrors([
            'employee_id' => 'The provided credentials do not match our records.',
        ])->onlyInput('employee_id');
    }

    public function logout(Request $request)
    {
        if ($request->wantsJson()) {
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully'
            ]);
        }

        Auth::guard('employee')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
