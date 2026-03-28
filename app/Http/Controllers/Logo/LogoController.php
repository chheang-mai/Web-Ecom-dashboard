<?php

namespace App\Http\Controllers\Logo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class LogoController extends Controller
{
    public function addLogo(){
        
        return view('Logo.add-logo');
    }
    public function submitLogo(Request $request){
       $validate = Validator::make($request->all(),[
            'thumbnail' => [
                'required',
                'mimes:jpg,png',
                'max:200'
               ]
        ]);
        if($validate->fails()){
            return redirect()->back()->withErrors($validate);
        }

        $image = $request->file('thumbnail');
        $filename = time() .'-'. $image->getClientOriginalName();
        $destination = './uploads';

        $image->move($destination,$filename);
        $result = DB::table('logos')->insert([
            'thumbnail' => $filename
        ]);
        if($result){
             logActivity('Add Logo View', 'Logo', 'User opened the add logo page');
            return redirect('list-logo')->with('success','logo uploaded Successfully');
        }
        else{
            return back()->with('error','Failed to Upload');

        }
    }
    public function listLogo(){
        $value = DB::table('logos')->orderby('created_at','desc')->get();
        return view('Logo.list-logo',['logo'=>$value]);
    }
    public function updateLogo($id){
        $logo =DB::table('logos')->where('id',$id)->get();
        return view('logo.update-logo',['logo' => $logo]);
    }
    public function updateSubmitLogo(Request $request,){
        $validate = Validator::make($request->all(),[
            'thumbnail' => [
                'required',
                'mimes:jpg,png',
                'max:200'
               ]
        ]);
        if($validate->fails()){
            return redirect()->back()->withErrors($validate);
        }

        $image = $request->file('thumbnail');
        $filename = time() .'-'. $image->getClientOriginalName();
        $destination = './uploads';

        $image->move($destination,$filename);
        $result = DB::table('logos')->where('id',$request -> id)->update([
            'thumbnail' => $filename
        ]);
        if($result){
            logActivity('Add Logo View', 'Logo', 'User opened the Update Logo page');
            return back()->with('success','Logo updated successfully');
        }
        else{
            return back()->with('error','   Failed to upload logo');
        }
}
public function destroy($id){
    $result = DB::table('logos')->where('id',$id)->delete();
    if($result){
        logActivity('Add Logo View', 'Logo', 'User opened the Delete Logo page');
        return response()->json([
            'success' => 'Deleted Success',
        ]);
    }
}
    
}