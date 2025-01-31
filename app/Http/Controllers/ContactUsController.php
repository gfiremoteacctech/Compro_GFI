<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContcatUs;
class ContactUsController extends Controller
{


    public function Contact(Request $request){
        $request->validate([
            'nama' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);

        $contactUs = ContcatUs::create($request->all());
        if($contactUs){
            return redirect()->back()->with('success', 'Pesan kamu sudah ke kirim');
        }else{
            return redirect()->back()->with('error', ':( huuff kamu gagal mengirim pesan coba lagi ya');
        }
    }
}
