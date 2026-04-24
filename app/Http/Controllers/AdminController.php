<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\City;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = Admin::orderBy('id', 'desc')->paginate(10);
        return response()->view('dashboard.admin.index', compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cities = City::all();
        return response()->view('dashboard.admin.create', compact('cities'));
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
            $admins = new Admin();
            $admins->email = $request->input('email');
            $admins->password = Hash::make($request->input('password'));

            $isSaved = $admins->save();
            if ($isSaved) {
                $users = new User();
                if(request()->hasFile('image')){
                    $image = $request->file('image');
                    $imageName = time().'image.'.$image->getClientOriginalExtension();
                    $image->move('storage/images/admin',$imageName);
                    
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

                $users->actor()->associate($admins);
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
    public function show( $id)
    { 
         $admins = Admin::findOrFail($id);
         $cities = City::all();
        return response()->view('dashboard.admin.show',compact('admins','cities'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cities = City::all();
        $admins = Admin::findOrFail($id);
        return response()->view('dashboard.admin.edit',compact('admins','cities'));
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
            $admins = Admin::findOrFail($id);

            $admins->email = $request->input('email');
            // $admins->password = Hash::make($request->input('password'));

            $isSaved = $admins->save();
            if ($isSaved) {
                $users = $admins->user;

                if(request()->hasFile('image')){
                    $image = $request->file('image');
                    $imageName = time().'image.'.$image->getClientOriginalExtension();
                    $image->move('storage/images/admin',$imageName);
                    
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

                $users->actor()->associate($admins);
                $isSaved = $users->save();

                return ['redirect'=>route('admins.index')];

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
    public function destroy(string $id)
    {
        $admin = Admin::findOrFail($id);
        if ($admin->user) {
             $admin->user->delete(); 
         }
    
         $admin->delete(); 

        return response()->json(['icon' => 'success', 'title' => 'Deleted successfully'], 200);
    }

}
