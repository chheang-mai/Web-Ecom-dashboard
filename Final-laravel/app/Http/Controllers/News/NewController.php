<?php

namespace App\Http\Controllers\News;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;

class NewController extends Controller
{
    public function New(){
        return view('new.add-new');
    }
    public function listNews(){
        $news = DB::table('news')->get();
        return view('new.list-new',compact('news'));
    }
    public function SubmitNew(Request $request){
        $validate = Validator::make($request->all(),[
            'title'=> 'required|string|max:100',
            'thumbnail' => 'required|mimes:jpg,jpeg,png',
            'description'=>'required'
        ]);
        if($validate->fails()){
            return redirect()->back()->withErrors($validate);
        }
        $thumbnail = $request->file('thumbnail');
        $filename = time()."-".$thumbnail->getClientOriginalName();
        $path ='C:\xampp\htdocs\profile';
        $thumbnail->move($path, $filename);

        $addLogo = DB::table(table: 'news')->insert([
            'description'=> $request->description,
            'views' => 0,
            'title' => $request->title,
            'banner' => $filename,
            'thumbnail' => $filename
        ]);

        if($addLogo){
            return redirect('/list-news')->with('success','Logo Upload Successful');
        }
    }
    public function updateNew($id){
        $show = DB::table('news')->where('id',$id)->get();
        return view('new.update-news',compact('show'));
    }
    public function updateSubmitNew(Request $request){
        if($request->hasFile('thumbnail')){
            $thumbnail = $request->file('thumbnail');
            $filename = time()."-".$thumbnail->getClientOriginalName();
            $path = 'C:\xampp\htdocs\profile';
            $thumbnail->move($path,$filename);
        }
        else{
            $filename = $request->OldThumbnial;
        }
        $upateNew = DB::table('news')->where('id',$request->id)->update([
            'title' => $request->title,
            'description'=> $request->description,
            'banner' => $filename,
            'thumbnail' => $filename,
            'views' => 0
        ]);
        if($upateNew){
            return redirect('/list-news')->with('success','Update successfuly');
        }
    }
    public function destroyNew($id){
        $result = DB::table('news')->where('id',$id)->delete();
        if($result){
            return response()->json([
                'success' => 'Deleted Success'
            ]);
        }
    }

}
