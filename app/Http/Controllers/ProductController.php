<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products=Product::with('suppliers')->orderBy('created_at', 'desc')->get();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers=Supplier::orderBy('name', 'asc')->get();
        return view('products.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'name'=>'required|min:3|max:255',
        'images'=>'required|mimes:jpg,jpeg,png|max:2048',
        'stock'=>'required|numeric|min:0|max:1000',
        'unit'=>'required|max:4',
        'price'=>'required',
        ]);

        $images=$request->file('images');
        $directory='images/';
        $filename=Str::random(10).'.'.$images->getClientOriginalExtension();
        Storage::putFileAs($directory, $images, $filename);

        $products=Product::create([
            'supplier_id' => $request->supplier_id,
            'name'=>$request->name,
            'images'=>$filename,
            'stock'=>$request->stock,
            'unit'=>$request->unit,
            'price'=>$request->price,
            'discount'=>$request->discount,
            'description'=>$request->description,
        ]);
        return redirect()->route('product.index',$products->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products=Product::find($id);
        return view('products.show', compact('products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $products=Product::find($id);
        $suppliers=Supplier::all();
        return view('products.edit', compact('products', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'name'=>'required|min:3|max:255',
        'images'=>'mimes:jpg,jpeg,png|max:2048',
        'stock'=>'required|numeric|min:0|max:1000',
        'unit'=>'required|max:4',
        'price'=>'required',
        ]);

        $products=Product::find($id);
        $filename=$products->images;

        if ($request->hasFile('images')) {
        $images=$request->file('images');
        $directory='images/';
        $filename=Str::random(10).'.'.$images->getClientOriginalExtension();
        Storage::putFileAs($directory, $images, $filename);
    }

        $products->update([
            'supplier_id' => $request->supplier_id,
            'name'=>$request->name,
            'images'=>$filename,
            'stock'=>$request->stock,
            'unit'=>$request->unit,
            'price'=>$request->price,
            'discount'=>$request->discount,
            'description'=>$request->description,
        ]);
        return redirect()->route('product.index',$products->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $products=Product::find($id)->delete();
        return redirect()->back();
    }
}
