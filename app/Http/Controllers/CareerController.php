<?php

namespace App\Http\Controllers;

use App\Models\ApplyCv;
use Illuminate\Http\Request;
use App\Models\Career;
class CareerController extends Controller
{
    public function career(){
        $career = Career::all();

        return view('Desktop.page.career', compact('career'));
    }

    public function applayCv(Request $request){

        $career = Career::where('career_id', $request->id_career)->first();

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'id_career' => 'required',
            'file_cv' => 'required|mimes:pdf|max:2048',
            'message' => 'required'
        ]);

        $input = $request->all();

            // dd('testing');
            if( $request->hasFile('file_cv')){

                $file = $request->file('file_cv');
                $fileName = $request->name. '_'. $file->getClientOriginalName();

                $destination = public_path('asset/file_cv');

                if(!file_exists($destination)){
                    mkdir($destination, 0777, true);
                }
                $file->move($destination, $fileName);

                $input['file_cv'] = 'asset/file_cv/'.$fileName;
            }



        $input['id_department']= $career->id_departement ;
        $input['id_position']=$career->id_position;

        $applayCv = ApplyCv::create($input);

        if($applayCv){
            return redirect()->back()->with('success', 'kamu berhasil applay cv');
        }else{
            return redirect()->back()->with('error', ':( huuff sepertinya ada yang salah , coba lagi ya');
        }
    }
}
