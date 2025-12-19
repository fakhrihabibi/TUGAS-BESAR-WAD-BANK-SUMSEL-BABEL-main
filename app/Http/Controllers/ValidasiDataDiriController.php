<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ValidasiDataDiriController extends Controller
{
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            $users = User::all();
            return response()->json([
                'success' => true,
                'data' => $users
            ]);
        }
        $users = User::all();
        return view('validasi_data_diri', compact('users'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User data deleted successfully'
            ]);
        }

        return redirect()->route('validasi.data.diri')->with('success', 'User data deleted successfully!');
    }
}
