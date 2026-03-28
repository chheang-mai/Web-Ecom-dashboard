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
    logActivity('Add New View', 'New', 'User opened the add new page');
    return view('new.add-new');
}

    public function listNews(){
        $news = DB::table('news')->get();
        return view('new.list-new',compact('news'));
    }
   public function SubmitNew(Request $request){
    $validate = Validator::make($request->all(), [
        'title'=> 'required|string|max:100',
        'thumbnail' => 'required|mimes:jpg,jpeg,png',
        'banner' => 'required|mimes:jpg,jpeg,png',
        'description'=>'required'
    ]);

    if($validate->fails()){
        return redirect()->back()->withErrors($validate);
    }

    $thumbnail = $request->file('thumbnail');
    $banner = $request->file('banner');

    $thumbnailName = time()."-thumb-".$thumbnail->getClientOriginalName();
    $bannerName = time()."-banner-".$banner->getClientOriginalName();

    $path = 'C:\xampp\htdocs\profile';
    $thumbnail->move($path, $thumbnailName);
    $banner->move($path, $bannerName);

    $addNews = DB::table('news')->insert([
        'description' => $request->description,
        'views' => 0,
        'title' => $request->title,
        'thumbnail' => $thumbnailName,
        'banner' => $bannerName
    ]);

    if($addNews){
        return redirect('/list-news')->with('success','News Upload Successful');
    }
}

    public function updateNew($id){
        $show = DB::table('news')->where('id',$id)->get();
        return view('new.update-news',compact('show'));
    }
   public function updateSubmitNew(Request $request)
{
    $path = 'C:\xampp\htdocs\profile';

    // Handle thumbnail
    if ($request->hasFile('thumbnail')) {
        $thumbnail = $request->file('thumbnail');
        $thumbFilename = time() . "-thumb-" . $thumbnail->getClientOriginalName();
        $thumbnail->move($path, $thumbFilename);
    } else {
        $thumbFilename = $request->OldThumbnail;
    }

    // Handle banner
    if ($request->hasFile('banner')) {
        $banner = $request->file('banner');
        $bannerFilename = time() . "-banner-" . $banner->getClientOriginalName();
        $banner->move($path, $bannerFilename);
    } else {
        $bannerFilename = $request->OldBanner;
    }

    $update = DB::table('news')->where('id', $request->id)->update([
        'title' => $request->title,
        'description' => $request->description,
        'banner' => $bannerFilename,
        'thumbnail' => $thumbFilename,
        'views' => 0
    ]);

    if ($update) {
        return redirect('/list-news')->with('success', 'Update successful');
    }

    return redirect()->back()->with('error', 'Update failed');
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
