<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;

class AdminController extends Controller
{
    public function dashboard()
    {
        $restaurants = Restaurant::all();
        return view('admin.dashboard', compact('restaurants'));
    }

    public function storeRestaurant(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'rules_file' => 'required|mimes:txt|max:2048' 
        ]);

        if ($request->hasFile('rules_file')) {
            $path = $request->file('rules_file')->store('restaurant_rules', 'public');
        }

        Restaurant::create([
            'name' => $request->name,
            'address' => $request->address,
            'certificate_path' => $path ?? null
        ]);

        return back()->with('success', 'რესტორანი წარმატებით დაემატა!');
    }
}
