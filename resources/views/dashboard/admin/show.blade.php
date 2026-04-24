@extends('dashboard.parent')

@section('Title','Show Admin')

@section('main_title','Show Admin details')

@section('sub_itle','Show admin')


@section('styles')

@endsection

@section('content')
<div class="card card-outline card-primary">
      <div class="card-header">
        <h3 class="card-title">Show data of admin</h3>
      </div>
    
    <form>
        <div class="card-body">
                <div class="row">
                   <div class="form-group col-md-4">
                        <label>City</label>
                        <select class="form-control select2" id="city_id" name="city_id" style="width: 100%;" disabled>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" @selected($city->id == $admins->user->city_id)>
                                    {{ $city->city_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="admin_name">First name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" disabled
                            value="{{ $admins->user->first_name }}">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="last_name">Last name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" disabled
                            value="{{ $admins->user->last_name }}">
                    </div>
                </div>


                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="mobile">Mobile</label>
                        <input type="text" class="form-control" id="mobile" name="mobile" disabled
                        value="{{ $admins->user->mobile }}">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="email">Email</label>
                        <input type="text" class="form-control" id="email" name="email" disabled
                        value="{{ $admins->email }}">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" disabled
                            value="{{ $admins->password }}">
                    </div>
                </div>


                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="code">Date Of Birth</label>
                        <input type="date" class="form-control" id="date" name="date" disabled
                        value="{{ $admins->user->date }}">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="address">Adress</label>
                        <input type="text" class="form-control" id="address" name="address" disabled
                        value="{{ $admins->user->address }}">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="gender">Gender</label>
                        <select name="gender" id="gender" class="form-select" style="width: 100%" disabled>
                            <option value="male" @selected($admins->user->gender == 'male')>Male</option>
                            <option value="female" @selected($admins->user->gender == 'female')>Female</option>
                        </select>
                    </div>

                        <div class="form-group col-md-6">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-select" style="width: 100%" disabled>
                                <option value="active" @selected($admins->user->status == 'active')>Active</option>
                                <option value="inactive" @selected($admins->user->status == 'inactive')>Inactive</option>
                            </select>
                        </div>
                </div>
                
                <div class="row">
                    <div class="form-group col-md-12">
                            <label for="image">Image</label>
                            <input type="file" class="form-control" id="image" name="image" disabled
                            value="{{ $admins->user->image }}">
                    </div>
                </div>

            </div> 

        <div class="card-footer">
            <a href="{{ route('admins.index') }}" class="btn btn-primary">Go Back</a>
        </div>
        
    </form>
</div>
@endsection

@section('scripts')

@endsection