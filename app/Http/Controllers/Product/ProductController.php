<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\CssSelector\XPath\Extension\FunctionExtension;

use function Ramsey\Uuid\v1;

class ProductController extends Controller
{
    public function addProduct(){
        $categories = DB::table('categories')->get();
        return view('products.add-product', compact('categories'));
        
    }
    public function listProduct(){
        $products = DB::table('products as p')
                    ->join('categories as c','p.category_id','=','c.id')
                    ->select(
                        'p.*',
                        'c.category_name',
                    )
                    ->get();
       
        return view('products.list-product',compact('products'));
    }
    public function updateProduct($id){
        $product = DB::table('products')->where('id',$id)->first();
        $size = ['S', 'M', 'L', 'XL', 'XXL'];
        $color = ['red','blue','green','white','black'];
        $categories = DB::table('categories')->get();
        // $productSizes = explode(',', $product->size);
        return view('products.update-product', [
        'product' => $product,
        'size' => $size,
        'color' => $color,
        'categories' => $categories,
        // 'productSizes' => $productSizes,
    ]);
        
    }
    public function updateSubmitProduct(Request $request){
       
      
        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail');
            $filename = time() . '-' . $image->getClientOriginalName();
            $destination = 'C:\xampp\htdocs\profile';
            $image->move($destination, name: $filename);
        } else {
           $filename = $request->oldThumbnail; 
        }
        $result = DB::table('products')->where('id',$request->id)->update([
            'thumbnail' => $filename, 
            'name' => $request->name,
            'qty' => $request->qty,
            'regular_price' => $request->regular_price,
            'sales_price' => $request->sale_price,
            'category_id' => $request->category,
            'color' => implode(',', $request->color),
            'size' => implode(',',$request->size),
            'description' => $request->description,
        ]); 
        if ($result) {
              logActivity('Add Product View', 'Product', 'User opened the Update Product page');
            return redirect('/list-product')->with('success', 'Product uploaded successfully');
        } else {
            return back()->with('error', 'Failed to upload product');
        }
    }
    public function destroyProduct($id){
        $result = DB::table('products')->where('id',$id)->delete();
        if($result){
              logActivity('Add Product View', 'Product', 'User opened the Delete Product page');
            return response()->json([
                'success' => 'Deleted Success',
            ]);
        }
    }
    
    public function submitProduct(Request $request){
        $validate = Validator::make($request->all(), [
            'thumbnail' => ['required', 'mimes:jpg,png', 'max:2048'],
            'name' => 'required|string|max:200',
            'qty' => 'required|integer',
            'regular_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'category' => 'required',
            'color' => 'required',
            'size' => 'required',
            'description' => 'required|string'
        ]);
    
        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        }
    
      
        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail');
            $filename = time() . '-' . $image->getClientOriginalName();
            $destination = 'C:\xampp\htdocs\profile';
            $image->move($destination, name: $filename);
        } else {
            return redirect()->back()->with('error', 'File upload failed');
        }
       
        $result = DB::table('products')->insert([
            'thumbnail' => $filename, 
            'name' => $request->name,
            'qty' => $request->qty,
            'regular_price' => $request->regular_price,
            'sales_price' => $request->sale_price,
            'category_id' => $request->category,
            'color' => implode(',', $request->color),
            'size' => implode(',',$request->size),
            'description' => $request->description,
        ]);
       
        if ($result) {
             logActivity('Add Product View', 'Product', 'User opened the add Product page');
            return redirect('/list-product')->with('success', 'Product uploaded successfully');
        } else {
            return back()->with('error', 'Failed to upload product');
        }
    }
    
}
