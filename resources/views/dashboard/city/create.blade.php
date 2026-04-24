@extends('dashboard.parent')

@section('Title','create city')

@section('main_title','create city')

@section('sub_itle','create city')


@section('styles')

@endsection

@section('content')
<div class="container-fluid">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Create New City</h3>
        </div>
        
        <form id="create-form">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Country</label>
                            <select class="form-control select2" id="country_id" name="country_id" style="width: 100%;">
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="city_name">City Name</label>
                            <input type="text" class="form-control" id="city_name" name="city_name" placeholder="Enter city name">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="street">Street</label>
                            <input type="text" class="form-control" id="street" name="street" placeholder="Enter street name">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="button" onclick="performStore()" class="btn btn-info">Create</button>
                <a href="{{ route('cities.index') }}" class="btn btn-primary">Go Back</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')

<script>
    function performStore(){
        let formData = new FormData();
        formData.append('city_name',document.getElementById('city_name').value);
        formData.append('street',document.getElementById('street').value);
        formData.append('country_id',document.getElementById('country_id').value);

        store('/cms/admin/cities', formData);
    }
</script>
@endsection