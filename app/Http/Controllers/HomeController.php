<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Article;
use App\Models\Auther;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // جلب الأعداد من قاعدة البيانات
        $admins = Admin::count();
        $authers = Auther::count();
        $articles = Article::count();
        $categories = Category::count();
        $countries = Country::count();
        $cities = City::count();


        return view('dashboard.home', compact(
            'admins',
            'authers',
            'articles',
            'categories',
            'countries',
            'cities'
        ));
    }
}
