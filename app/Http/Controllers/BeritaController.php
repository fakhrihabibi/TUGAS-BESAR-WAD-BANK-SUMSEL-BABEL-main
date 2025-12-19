<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;

class BeritaController extends Controller
{
    public function index()
    {
        if (request()->wantsJson()) {
            $beritas = News::all();
            return response()->json([
                'success' => true,
                'data' => $beritas
            ]);
        }
        $beritas = News::all();
        return view('manajemen_berita', compact('beritas'));
    }

    public function create()
    {
        return view('manajemen_berita_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $berita = News::create($request->all());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $berita,
                'message' => 'Berita created successfully'
            ], 201);
        }

        return redirect()->route('berita.index')->with('success', 'Berita created successfully.');
    }

    public function destroy($id)
    {
        $berita = News::findOrFail($id);
        $berita->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Berita deleted successfully'
            ]);
        }

        return redirect()->route('berita.index')->with('success', 'Berita deleted successfully.');
    }
} 