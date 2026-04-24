<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Auther;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index()
    {
        $articles = Article::orderBy('id','desc')->paginate(10);
        return response()->view('dashboard.article.index',compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $authers = Auther::all();
        return response()->view('dashboard.article.create',compact('categories','authers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator($request->all(),[
            'title' => 'required',
            'short_description' => 'required',
            'full_description' => 'required',
            'category_id' => 'required',
            'auther_id' => 'required',
            'image' => 'nullable|image',
        ]);

        if(! $validator->fails()){
            $articles = new Article();

            $articles->title = $request->input('title');
            $articles->short_description = $request->input('short_description');
            $articles->full_description = $request->input('full_description');
            $articles->category_id = $request->input('category_id');
            $articles->auther_id = $request->input('auther_id');      
            
            if(request()->hasFile('image')){
                    $image = $request->file('image');
                    $imageName = time().'image.'.$image->getClientOriginalExtension();
                    $image->move('storage/images/article',$imageName);
                    
                    $articles->image = $imageName;
                }

            $isSaved = $articles->save();

            return response()->json([
                'icon' => 'success' ,
                'title'=>'Created successfully'
            ],200);
        }else{
            return response()->json([
                'icon' => 'error' ,
                'title' => $validator->getMessageBag()->first(),
            ],400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $articles = Article::findOrFail($id);
        return response()->view('dashboard.article.show',compact('articles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $articles = Article::findOrFail($id);
        return response()->view('dashboard.article.edit',compact('articles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator($request->all(),[
            'title' => 'required',
            'short_description' => 'required',
            'full_description' => 'required',
            'category_id' => 'required',
            'auther_id' => 'required',
            'image' => 'nullable|image',
        ]);

        if(! $validator->fails()){
                       
            $articles = Article::findOrFail($id);

            $articles->title = $request->input('title');
            $articles->short_description = $request->input('short_description');
            $articles->full_description = $request->input('full_description');
            $articles->category_id = $request->input('category_id');
            $articles->auther_id = $request->input('auther_id');

            if(request()->hasFile('image')){
                    $image = $request->file('image');
                    $imageName = time().'image.'.$image->getClientOriginalExtension();
                    $image->move('storage/images/article',$imageName);
                    
                    $articles->image = $imageName;
                }
                
            $isUpdated = $articles->save();
            
            return ['redirect'=>route('articles.index')];

        }else{
             return response()->json([
                'icon' => 'error' ,
                'title' => $validator->getMessageBag()->first(),
            ],400);

        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $articles = Article::destroy($id);
    }
}
