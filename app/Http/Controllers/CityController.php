<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $cities = City::with('country')->orderBy('id','desc')->withoutTrashed()->paginate(10);
        return response()->view('dashboard.city.index',compact('cities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::all();
        return response()->view('dashboard.city.create',compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $validator = Validator($request->all(),[
            'city_name' => 'required|string|min:3|max:20',
            'street' => 'required',
            'country_id'=>'nullable'
        ]);


        if(! $validator->fails()){
            $cities = new City();
            $cities->city_name = $request->input('city_name');
            $cities->street = $request->input('street');
            $cities->country_id = $request->input('country_id');

            $isSaved = $cities->save();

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
         $cities = City::findOrFail($id);
        return response()->view('dashboard.city.show',compact('cities'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $countries = Country::all();
        $cities = City::findOrFail($id);
        return response()->view('dashboard.city.edit',compact('cities','countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         $validator = Validator($request->all(),[
            'city_name' => 'required|string|min:3|max:20',
            'street' => 'required|min:2',
            'country_id'=> 'nullable'
        ]);


        if(! $validator->fails()){
                       
            $cities = City::findOrFail($id);

            $cities->city_name = $request->input('city_name');
            $cities->street = $request->input('street');
            $cities->country_id = $request->input('country_id');

            $isUpdated = $cities->save();

            return ['redirect'=>route('cities.index')];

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
        $countries = City::destroy($id);
    }

     public function trashed()
    {
        $cities = City::onlyTrashed()->orderBy('deleted_at','desc')->get();
        return response()->view('dashboard/City/trashed',compact('cities'));
    }

    public function restore($id){
        $cities = City::onlyTrashed()->findOrFail($id)->restore();
            return back()->with('success','success');
    }

     public function force($id){
        $cities = City::onlyTrashed()->findOrFail($id)->forceDelete();
            // return back()->with('success','success'); 
        if ($cities) {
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
        City::onlyTrashed()->restore();
        return back()->with('success', 'All countries restored successfully!');
    }


    public function emptyBin()
    {
        $deleted = City::onlyTrashed()->forceDelete();

        if ($deleted) {
            return response()->json([
                'icon' => 'success',
                'title' => 'Bin Emptied!',
                'text' => 'All records have been permanently deleted.'
            ], 200);
        }
    }
}
