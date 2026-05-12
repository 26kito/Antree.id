<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    public function create()
    {
        return view('businesses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'address' => ['nullable'],
            'queue_prefix' => ['required', 'max:3'],
        ]);

        Business::create([
            'owner_id' => auth()->id(),
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'address' => $validated['address'],
            'queue_prefix' => strtoupper($validated['queue_prefix']),
        ]);

        return redirect()->route('dashboard');
    }
}
