<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
class ArticleController extends Controller
{
    public function index(){
        $getAll = Article::latest()->paginate(6);
        $firstNew = Article::latest()->first();
        $populerArticle =Article::latest()->take(3)->get();

        return view('Desktop.page.articel.articel', compact('getAll', 'firstNew', 'populerArticle'));
    }

    public function details($article){
        $articles = Article::where('slug_', $article)->first();
        $morePopuler = Article::latest()->take(4)->get();

        return view('Desktop.page.articel.detail_articel', compact('articles', 'morePopuler'));
    }
}
