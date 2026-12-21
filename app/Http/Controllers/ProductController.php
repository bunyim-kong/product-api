<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id', 'asc')->paginate(8);

        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'des' => 'required|string',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $imagePath = null;

        try {

            if ($request->hasFile('image')) {

                $image = $request->file('image');

                $filename = $image->hashName();

                $image->move(public_path('images'), $filename);

                $imagePath = 'images/' . $filename;
                $data['image'] = $imagePath;
            }

            Product::create($data);
        } catch (\Throwable $e) {

            if ($imagePath) {
                \Illuminate\Support\Facades\File::delete(public_path($imagePath));
            }

            report($e);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to save product.');
        }

        return redirect('/products')
            ->with('success', 'New product saved!');
    }
}
