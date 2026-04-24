<?php

namespace App\Http\Controllers;

use App\Models\Auther;
use App\Models\City;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class AutherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authers = Auther::withCount('articles')->orderBy('id', 'desc')->paginate(10);
        return response()->view('dashboard.auther.index', compact('authers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cities = City::all();
        return response()->view('dashboard.auther.create', compact('cities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required',
            'image' => 'nullable|image',
            'gender' => 'required',
            'city_id' => 'required',
        ]);

        if (!$validator->fails()) {
            $authers = new Auther();
            $authers->email = $request->input('email');
            $authers->password = Hash::make($request->input('password'));

            $isSaved = $authers->save();
            if ($isSaved) {
                $users = new User();
                if(request()->hasFile('image')){
                    $image = $request->file('image');
                    $imageName = time().'image.'.$image->getClientOriginalExtension();
                    $image->move('storage/images/auther',$imageName);
                    
                    $users->image = $imageName;
                }
                $users->first_name = $request->input('first_name');
                $users->last_name = $request->input('last_name');
                $users->mobile = $request->input('mobile');
                $users->address = $request->input('address');
                $users->date = $request->input('date');
                $users->gender = $request->input('gender');
                $users->status = $request->input('status');
                
                $users->city_id = $request->input('city_id');

                $users->actor()->associate($authers);
                $isSaved = $users->save();

                return response()->json([
                    'icon' => 'success',
                    'title' => 'Created successfully'
                ], 200);

            }
        } else {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);

        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         $authers = Auther::findOrFail($id);
         $cities = City::all();
        return response()->view('dashboard.auther.show',compact('authers','cities'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cities = City::all();
        $authers = Auther::findOrFail($id);
        return response()->view('dashboard.auther.edit',compact('authers','cities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'password' => 'nullable',
            'image' => 'nullable|image',
            'gender' => 'required',
            'city_id' => 'required',
        ]);

        if (! $validator->fails()) {
            $authers = Auther::findOrFail($id);

            $authers->email = $request->input('email');
            $authers->password = Hash::make($request->input('password'));

            $isSaved = $authers->save();
            if ($isSaved) {
                $users = $authers->user;

                if(request()->hasFile('image')){
                    $image = $request->file('image');
                    $imageName = time().'image.'.$image->getClientOriginalExtension();
                    $image->move('storage/images/auther',$imageName);
                    
                    $users->image = $imageName;
                }
                $users->first_name = $request->input('first_name');
                $users->last_name = $request->input('last_name');
                $users->mobile = $request->input('mobile');
                $users->address = $request->input('address');
                $users->date = $request->input('date');
                $users->gender = $request->input('gender');
                $users->status = $request->input('status');
               
                $users->city_id = $request->input('city_id');

                $users->actor()->associate($authers);
                $isSaved = $users->save();

                return ['redirect'=>route('authers.index')];

            }
        } else {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);

        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $authers = Auther::findOrFail($id);
        if ($authers->user) {
            $authers->user->delete(); 
         }
    
         $authers->delete(); 

        return response()->json(['icon' => 'success', 'title' => 'Deleted successfully'], 200);
    }
}
