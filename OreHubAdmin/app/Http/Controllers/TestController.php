<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function create()
    {
        return view('test');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specifications' => 'nullable|array',
            'specifications.*.key' => 'required|string|max:255',
            'specifications.*.value' => 'required|string|max:255',
        ]);

        $specifications = [];
        if ($request->has('specifications')) {
            foreach ($request->specifications as $spec) {
                $specifications[$spec['key']] = $spec['value'];
            }
        }

        Test::create([
            'name' => $request->name,
            'specifications' => $specifications,
        ]);

        return redirect()->route('test.create')->with('success', 'Data saved successfully.');
    }
}