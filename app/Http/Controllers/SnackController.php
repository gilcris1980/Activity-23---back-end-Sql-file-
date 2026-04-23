<?php

namespace App\Http\Controllers;

use App\Models\Snack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // Import ito para sa pag-delete ng physical image file

class SnackController extends Controller
{
    // 1. Ipakita ang Dashboard na may listahan ng snacks
    public function index()
    {
        $snacks = Snack::all();
        return view('dashboard', compact('snacks'));
    }

    // 2. Logic para mag-save ng bagong snack
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            // Gumagawa ng unique filename gamit ang timestamp
            $imageName = time().'.'.$request->image->extension();  
            
            // Dito isasave ang file sa public/images folder na ginawa mo
            $request->image->move(public_path('images'), $imageName);
        }

        Snack::create([
            'name' => $request->name,
            'price' => $request->price,
            'image' => $imageName,
        ]);

        return redirect()->back()->with('success', 'Snack added successfully!');
    }

    // 3. Remove the specified resource (Para gumana ang DELETE button)
    public function destroy(string $id)
    {
        $snack = Snack::findOrFail($id);

        // Opsyonal: Burahin din ang physical file sa public/images folder para hindi mapuno ang laptop mo
        if ($snack->image) {
            $imagePath = public_path('images/' . $snack->image);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        $snack->delete();

        return redirect()->back()->with('success', 'Snack deleted successfully!');
    }

    // Ang mga functions sa ibaba ay pwede mong iwanang blanko muna
    public function show(string $id) { }
    public function edit(string $id) { }
    public function update(Request $request, string $id) { }
}