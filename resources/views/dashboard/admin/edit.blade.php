@extends('dashboard.parent')

@section('Title', 'Edit Admin')

@section('main_title', 'Edit Admin')

@section('sub_itle', 'Edit admin')


@section('styles')

@endsection

@section('content')
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Edit data of admin</h3>
        </div>

        <form>

            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-4">
                        <label>City</label>
                        <select class="form-control select2" id="city_id" name="city_id" style="width: 100%;">
                            @foreach ($cities as $city)
                                <option @if($city->id == $admins->user->city->city_id) selected @endif value="{{ $city->id ?? ""}}">
                                    {{ $city->city_name ?? ""}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="first_name">First name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name"
                            value="{{ $admins->user->first_name }}" required placeholder="Enter First name">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="code">Last name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name"
                           value="{{ $admins->user->last_name }}" required placeholder="Enter Last name">
                    </div>
                </div>


                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="mobile">Mobile</label>
                        <input type="text" class="form-control" id="mobile" name="mobile" 
                        value="{{ $admins->user->mobile }}" required placeholder="Enter mobile">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="email">Email</label>
                        <input type="text" class="form-control" id="email" name="email" 
                        value="{{ $admins->email }}" required placeholder="Enter email">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            value="{{ $admins->password }}" required placeholder="Enter password">
                    </div>
                </div>


                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="code">Date Of Birth</label>
                        <input type="date" class="form-control" id="date" name="date" 
                        value="{{ $admins->user->date }}" required placeholder="Enter date">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="address">address</label>
                        <input type="text" class="form-control" id="address" name="address" 
                        value="{{ $admins->user->address }}" required placeholder="Enter address">
                    </div>
                </div>


                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="gender">Gender</label>
                        <select name="gender" id="gender" class="form-select form-select" style="width: 100%">
                            <option selected hidden>{{$admins->user->gender}}</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-select form-select" style="width: 100%">
                            <option selected hidden>{{ $admins->user->status }}</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>


                <div class="row">
                    <div class="form-group col-md-12">
                        <label for="image">Image</label>
                        <input type="file" class="form-control" id="image" name="image" placeholder="select image"
                            accept="image/*">
                    </div>
                </div>

            </div>

            <div class="card-footer">
                <button type="button" onclick="performUpdate({{ $admins->id }})" class="btn btn-info">Save
                    changes</button>
                <a href="{{ route('admins.index') }}" type="submit" class="btn btn-primary">Go Back</a>
            </div>

        </form>
    </div>
@endsection

@section('scripts')

    <script>
        function performUpdate(id) {
            let formData = new FormData();
            formData.append('city_id', document.getElementById('city_id').value);
            formData.append('first_name', document.getElementById('first_name').value);
            formData.append('last_name', document.getElementById('last_name').value);
            formData.append('mobile', document.getElementById('mobile').value);
            formData.append('email', document.getElementById('email').value);
            formData.append('address', document.getElementById('address').value);
            formData.append('date', document.getElementById('date').value);
            formData.append('gender', document.getElementById('gender').value);
            formData.append('status', document.getElementById('status').value);
            formData.append('image', document.getElementById('image').files[0]);

            storeRoute('/cms/admin/admins_update/'+id, formData)
        }

    </script>
@endsection