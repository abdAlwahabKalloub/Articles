<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = Country::withCount('cities')->orderBy('id','desc')->withoutTrashed()->paginate(10);
        return response()->view('dashboard.country.index',compact('countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->view('dashboard.country.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator($request->all(),[
            'country_name' => 'required|string|min:3|max:20',
            'code' => 'required|digits:4'
        ],[
            'country_name.required' => 'You must fill country name field',
            'country_name.min' => 'You must enter name more than 3 characters',
            'country_name.max' => 'You must enter name less than 3 characters',
            'code.required' => 'You must fill country code field',
            'code.digits' => 'You must fill country code by 4 digits',

        ]);


        if($validator->fails()){
            return response()->json([
                'icon' => 'error' ,
                'title' => $validator->getMessageBag()->first(),
            ],400);
        }else{

            $countries = new Country();
            $countries->country_name = $request->input('country_name');
            $countries->code = $request->input('code');
            $isSaved = $countries->save();

            return response()->json([
                'icon' => 'success' ,
                'title'=>'Created successfully'
            ],200);
        }


        
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         $countries = Country::findOrFail($id);
        return response()->view('dashboard.country.show',compact('countries'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $countries = Country::findOrFail($id);
        return response()->view('dashboard.country.edit',compact('countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator($request->all(),[
            'country_name' => 'required|string|min:3|max:20',
            'code' => 'required|digits:4'
        ],[
            'country_name.required' => 'You must fill country name field',
            'country_name.min' => 'You must enter name more than 3 characters',
            'country_name.max' => 'You must enter name less than 20 characters',
            'code.required' => 'You must fill country code field',
            'code.digits' => 'You must fill country code by 4 digits',

        ]);


        if(! $validator->fails()){
                       
            $countries = Country::findOrFail($id);

            $countries->country_name = $request->input('country_name');
            $countries->code = $request->input('code');

            $isUpdated = $countries->save();
            
            return ['redirect'=>route('countries.index')];
            // return response()->json([
            //     'icon' => 'success' ,
            //     'title'=>'Updated successfully'
            // ],200);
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
        $countries = Country::destroy($id);
    }


     public function trashed()
    {
        $countries = Country::onlyTrashed()->orderBy('deleted_at','desc')->get();
        return response()->view('dashboard/country/trashed',compact('countries'));
    }

    public function restore($id){
        $countries = Country::onlyTrashed()->findOrFail($id)->restore();
            return back()->with('success','success');
    }

     public function force($id){
        $countries = Country::onlyTrashed()->findOrFail($id)->forceDelete();
            // return back()->with('success','success'); 
        if ($countries) {
            return response()->json([
                'icon' => 'success',
                'title' => 'Delete',
                'text' => 'Deleted successfully'
            ], 200); // كود 200 يعني نجاح العملية
        } else {
            return response()->json([
                'icon' => 'error',
                'title' => 'Failed',
                'text' => 'Deleted failed'
            ], 400);
         }    
    }

    public function restoreAll()
    {
        Country::onlyTrashed()->restore();
        return back()->with('success', 'All countries restored successfully!');
    }


    public function emptyBin()
    {
        $deleted = Country::onlyTrashed()->forceDelete();

        if ($deleted) {
            return response()->json([
                'icon' => 'success',
                'title' => 'Bin Emptied!',
                'text' => 'All records have been permanently deleted.'
            ], 200);
        }
    }
}