<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formulir;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ValidasiFormulirController extends Controller
{
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            $formulirs = Formulir::all();
            return response()->json([
                'success' => true,
                'data' => $formulirs
            ]);
        }
        $formulirs = Formulir::all();
        return view('validasi_formulir', compact('formulirs'));
    }

    public function destroy($id)
    {
        $formulir = Formulir::findOrFail($id);
        $formulir->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Formulir deleted successfully'
            ]);
        }

        return redirect()->back();
    }
} 