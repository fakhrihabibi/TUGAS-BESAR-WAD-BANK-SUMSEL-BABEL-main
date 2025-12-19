<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    public function index()
    {
        if (request()->wantsJson()) {
            $faqs = Faq::all();
            return response()->json([
                'success' => true,
                'data' => $faqs
            ]);
        }
        $faqs = Faq::all();
        return view('manajemen_faq', compact('faqs'));
    }

    public function create()
    {
        return view('manajemen_faq_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        $faq = Faq::create($request->all());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $faq,
                'message' => 'FAQ created successfully'
            ], 201);
        }

        return redirect()->route('faq.index')->with('success', 'FAQ created successfully.');
    }

    public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'FAQ deleted successfully'
            ]);
        }

        return redirect()->route('faq.index')->with('success', 'FAQ deleted successfully.');
    }
}
