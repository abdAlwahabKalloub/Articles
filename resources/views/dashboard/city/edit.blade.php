@extends('dashboard.parent')

@section('Title','Edit city')

@section('main_title','Edit city')

@section('sub_itle','Edit city')


@section('styles')

@endsection

@section('content')
<div class="container-fluid">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Edit City</h3>
        </div>
        
        <form id="create-form">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Country</label>
                            <select class="form-control select2" id="country_id" name="country_id" style="width: 100%;">
                            <!-- <option selected>{{ $cities->country->country_name ?? "" }}</option> -->
                                @foreach ($countries as $country)
                                    <!-- <option value="{{ $country->id }}">{{ $country->country_name }}</option> -->
                                     <option @if($country->id == $cities->country_id) selected @endif value="{{ $country->id ?? ""}}">
                                        {{ $country->country_name ?? ""}}</option>
                                     </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="city_name">City Name</label>
                            <input type="text" class="form-control" id="city_name" name="city_name" placeholder="Eidt city name"
                            value="{{ $cities->city_name }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="street">Street</label>
                            <input type="text" class="form-control" id="street" name="street" placeholder="Edit street name"
                            value="{{ $cities->street }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="button" onclick="performUpdate({{ $cities->id }})" class="btn btn-info">save changes</button>
                <a href="{{ route('cities.index') }}" type="submit" class="btn btn-primary">Go Back</a>
        </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')

<script>
    function performUpdate(id){
        let formData = new FormData();
        formData.append('city_name',document.getElementById('city_name').value);
        formData.append('street',document.getElementById('street').value);
        formData.append('country_id', document.getElementById('country_id').value);

        storeRoute('/cms/admin/cities_update/'+id, formData)
    }
</script>
@endsection