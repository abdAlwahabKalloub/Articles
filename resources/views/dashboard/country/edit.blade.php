@extends('dashboard.parent')

@section('Title','Edit country')

@section('main_title','Edit country')

@section('sub_itle','Edit country')


@section('styles')

@endsection

@section('content')
   <div class="card card-outline card-primary">
      <div class="card-header">
        <h3 class="card-title">Edit data of Country</h3>
      </div>
    
    <form>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="country_name">Country Name</label>
                        <input type="text" 
                        class="form-control" 
                        id="country_name" 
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
                         id="code" 
                         name="code" 
                         placeholder="Enter code"
                         value="{{ $countries->code }}"
                         required>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="button" onclick="performUpdate({{ $countries->id }})" class="btn btn-info">Save changes</button>
            <a href="{{ route('countries.index') }}" type="submit" class="btn btn-primary">Go Back</a>
        </div>
        
    </form>
</div>
@endsection

@section('scripts')

<script>
    function performUpdate(id){
        let formData = new FormData();
        formData.append('country_name',document.getElementById('country_name').value);
        formData.append('code',document.getElementById('code').value);

        storeRoute('/cms/admin/countries_update/'+id, formData)
    }
</script>
@endsection