<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
class HomeController extends Controller
{
    public function home(){
        $article = Article::latest()->take(3)->get();
        return view('Desktop.page.home', compact('article'));
    }

    
}
