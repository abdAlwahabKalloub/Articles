@extends('dashboard.parent')

@section('Title','Show city')

@section('main_title','Show city details')

@section('sub_itle','Show city')


@section('styles')

@endsection

@section('content')
   <div class="card card-outline card-primary">
      <div class="card-header">
        <h3 class="card-title">Show data of city</h3>
      </div>
    
    <form>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="city_name">city Name</label>
                        <input type="text" 
                        class="form-control" 
                        id="city_name" disabled
                        name="city_name" 
                        placeholder="Enter city name"
                        value="{{ $cities->city_name }}"
                        required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="street">street</label>
                        <input type="text" 
                        class="form-control"
                         id="street" disabled
                         name="street" 
                         placeholder="Enter street"
                         value="{{ $cities->street }}"
                         required>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <a href="{{ route('cities.index') }}" class="btn btn-primary">Go Back</a>
        </div>
        
    </form>
</div>
@endsection

@section('scripts')

@endsection