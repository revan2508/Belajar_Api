<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::latest()->get();
        $res = [
            'successs'=> true,
            'data'=>$product,
            'message'=>'List Product',
        ];
        return response()->json($res,200);
    }

  

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name'=>'required',
            'description'=>'required',
            'price'=>'required|numeric',
            'image'=>'required|image|mimes:jpg,jpeg,png|max:2048',
         ]);

         $product = new Product;
         $product-> name = $request-> name;
         $product-> description = $request-> description;
         $product-> price = $request-> price;
         //upload image
         if($request->hasFile('image')){
           $paht = $request->file('image')->store('product', 'public');
           $product->image = $paht; 
         }
         $product->save();

         //buat response
         $res = [
            'success'=> true,
            'data'=> $product,
            'message'=> 'Store Product',
         ];

         return response()->json($res, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::find($id);
        if(! $product){
            return response()->json([
               'message'=>'Data Not Found',
            ],404);
        }

        return response()->json([
            'success'=>true,
            'data'=>$product,
            'message'=>'Show Data',
        ],200);
    }

   

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
            'name'=>'required',
            'description'=>'required',
            'price'=>'required|numeric',
            'image'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
         ]);

         $product = Product::find($id);
         $product-> name = $request-> name;
         $product-> description = $request-> description;
         $product-> price = $request-> price;
         //upload image
         if($request->hasFile('image')){
            if($product->image && Storage::disk('public')->exists($product->image)){
                // hapus foto sebelumnya
                Storage::disk('public')->delete($product->image);

                // upload foto baru
                 $paht = $request->file('image')->store('product', 'public');
                 $product->image = $paht; 
            }
         }
         $product->save();

         //buat response
         $res = [
            'success'=> true,
            'data'=> $product,
            'message'=> 'Store Product',
         ];

         return response()->json($res, 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if(! $product){
            return response()->json(['massege'=>'Data Not Found'],404);
        }
         if($product->image && Storage::disk('public')->exists($product->image)){
                Storage::disk('public')->delete($product->image);
         }

         $product->delete();
         return response()->json([
            'success'=>true,
            'message'=>'Data Deleted',
         ],200);
    }
}
