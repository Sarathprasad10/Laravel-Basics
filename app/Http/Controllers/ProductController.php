<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    //
    public function index(){
        $products = Product::all();
        return view('products.index',['products'=>$products]);
    }
    public function create(){
        return view('products.create');
    }
    public function store(Request $request){
       // dd($request); this will dump date form the view
       $data =$request->validate([
        'name'=>'required',
        'qty'=>'required|numeric',
        'price'=>'required|decimal:0,2',
        'description'=>'nullable'
       ]);
        $newProduct = Product::create($data); // this line is to pass the data to product model so that the dat coud be saved into database

        return redirect(route('product.index'));
    }
   
     public function edit(Product $product)
    {
        return view('products.edict',['product'=>$product]);
    }
    public function update(Product $product,Request $request)
    {
        $data =$request->validate([
        'name'=>'required',
        'qty'=>'required|numeric',
        'price'=>'required|decimal:0,2',
        'description'=>'nullable'
       ]);

       $product->update($data);
       return redirect(route('product.index'))->with('success','Product Update Successfully');
    }
    public function destroy(product $product)
    {
        $product->delete();
       return redirect(route('product.index'))->with('Delete','Product Deleted Successfully');
    }
}
