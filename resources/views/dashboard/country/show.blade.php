@extends('dashboard.parent')

@section('Title','Show country')

@section('main_title','Show country details')

@section('sub_itle','Show country')


@section('styles')

@endsection

@section('content')
   <div class="card card-outline card-primary">
      <div class="card-header">
        <h3 class="card-title">Show data of Country</h3>
      </div>
    
    <form>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="country_name">Country Name</label>
                        <input type="text" 
                        class="form-control" 
                        id="country_name" disabled
                        name="country_name" 
                        placeholder="Enter country name"
                        value="{{ $countries->country_name }}"
                        required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="code">Code</label>
                        <input type="text" 
                        class="form-control"
                         id="code" disabled
                         name="code" 
                         placeholder="Enter code"
                         value="{{ $countries->code }}"
                         required>
                    </div>
                </div>
            <div class="row">
                <div class="form-group col-md-12">
                  <br>  <label>List of country cities</label> <br>
                   @foreach ($countries->cities as $city)
                        <input type="text" 
                        value="{{ $city->city_name ?? ""}}"
                        class="form-control-solid" 
                        style="background-color: #ffa2e0; color: #333; border: 1px solid #5f9adc;"
                        disabled>
                        <span> </span>
                   @endforeach
                </div>
            </div>

         </div>


        </div>

        <div class="card-footer">
            <a href="{{ route('countries.index') }}" class="btn btn-primary">Go Back</a>
        </div>
        
    </form>
</div>
@endsection

@section('scripts')

@endsection