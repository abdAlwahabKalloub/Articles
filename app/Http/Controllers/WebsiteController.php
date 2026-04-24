<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index()
    {
        $latestArticle = Article::with('category')->latest()->first();

        $categories = Category::latest()->take(3)->get();
        $last_3 = collect();

        foreach ($categories as $category) {
            $article = $category->articles()->latest()->first();
            if ($article) {
                $last_3->push($article);
            }
        }

        if ($last_3->count() < 3) {
            $needed = 3 - $last_3->count();
            $extra = Article::whereNotIn('id', $last_3->pluck('id'))
                ->latest()
                ->take($needed)
                ->get();
            $last_3 = $last_3->merge($extra);
        }

        return view('website.index', compact('latestArticle', 'last_3'));
    }

    public function show($id)
    {
        $articles = Article::with(['auther', 'category'])->findOrFail($id);

        $latestArticle = Article::latest()->first();

        return response()->view('website.article_details', compact('articles' , 'latestArticle'));
    }

    public function list()
    {
        $categories = Category::with([
            'articles' => function ($query) {
                $query->latest();
            }
        ])->get();

         $latestArticle = Article::latest()->first();
        return response()->view('website.list_articles', compact('categories' , 'latestArticle'));
    }



}
