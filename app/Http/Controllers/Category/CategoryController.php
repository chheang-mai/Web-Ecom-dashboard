<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;

use function Ramsey\Uuid\v1;

class CategoryController extends Controller
{
    public function addCate() {
    logActivity('Add Category View', 'Category', 'Opened the add category form');
    return view('Category.add-cate');
}

    public function submitCate(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:20'
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }
        $result = DB::table('categories')->insert([
            'category_name'=> $request->name
        ]);
        if($result){
            return redirect('/list-cate')->with('success','Add Category success');
        }
        dd($request->all()); 
    }
    
    public function listCate(){
        $categories = DB::table('categories')->orderBy('id','desc')->get();
        return view('Category.list-cate',compact('categories'));
    }
    public function updateCate($id){
        $categories = DB::table('categories')->where('id',$id)->get();
        return view('category.update-cate',compact('categories'));
    }
    public function updateSubmitCate(Request $request){
        $validate = Validator::make($request->all(),[
            'category_name' => 'required|string|max:30'
        ]);
        if($validate->fails()){
            return redirect()->back()->withErrors($validate);
        }
        $result = DB::table('categories')->where('id',$request->id)->update([
            'category_name' => $request->category_name
        ]);
        if($result){
            return redirect('/list-cate')->with('success','Update successfuly');
        }
    }
    public function destroyCate($id){
        $destroy = DB::table('categories')->where('id',$id)->delete();
        if($destroy){
            return response()->json([
                'success' => 'Delete Success'
            ]);
        }
    }
}
