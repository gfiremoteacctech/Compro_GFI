<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContcatUs;
use App\Mail\ContactUsMail;
use Illuminate\Support\Facades\Mail;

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
            $data = [
                'name'    => $contactUs->nama,
                'email'   => $contactUs->email,
                'phone'   => $contactUs->phone,
                'message' => $contactUs->message,
            ];

            Mail::to(env('MAIL_USERNAME'))->send(new ContactUsMail($data));

            return redirect()->back()->with('success', 'Pesan kamu sudah ke kirim');
        }else{
            return redirect()->back()->with('error', ':( huuff kamu gagal mengirim pesan coba lagi ya');
        }
    }
}
