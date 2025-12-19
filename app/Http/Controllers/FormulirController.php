<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formulir;
use Illuminate\Validation\ValidationException;

class FormulirController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'no_ktp' => 'required|string|max:255',
                'nama' => 'required|string|max:255',
                'npwp' => 'nullable|string|max:255',
                'tempat_lahir' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date',
                'nama_ibu' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'jenis_kelamin' => 'required|string|in:Laki-Laki,Perempuan',
                'no_telepon' => 'required|string|max:255',
                'signature_upload' => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:2048',
            ]);

            $signaturePath = null;
            if ($request->hasFile('signature_upload')) {
                $signaturePath = $request->file('signature_upload')->store('signatures', 'public');
            }

            Formulir::create(array_merge($validatedData, ['signature_path' => $signaturePath]));

            return redirect()->back()->with('status', 'formulir_submitted')->with('message', 'Formulir berhasil disimpan!');
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput()->with('status', 'formulir_error')->with('error_type', 'validation_error');
        }
    }

    public function storeApi(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'no_ktp' => 'required|string|max:255',
                'nama' => 'required|string|max:255',
                'npwp' => 'nullable|string|max:255',
                'tempat_lahir' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date',
                'nama_ibu' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'jenis_kelamin' => 'required|string|in:Laki-Laki,Perempuan',
                'no_telepon' => 'required|string|max:255',
                'signature_upload' => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:2048',
            ]);

            $signaturePath = null;
            if ($request->hasFile('signature_upload')) {
                $signaturePath = $request->file('signature_upload')->store('signatures', 'public');
            }

            $formulir = Formulir::create(array_merge($validatedData, ['signature_path' => $signaturePath]));

            return response()->json(['success' => true, 'message' => 'Formulir berhasil disimpan!', 'data' => $formulir], 201);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $e->errors()], 422);
        }
    }
}
