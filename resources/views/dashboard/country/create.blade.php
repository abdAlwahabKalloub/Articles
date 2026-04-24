@extends('dashboard.parent')

@section('Title','create country')

@section('main_title','create country')

@section('sub_itle','create country')


@section('styles')

@endsection

@section('content')
   <div class="card card-outline card-primary">
      <div class="card-header">
        <h3 class="card-title">Create New Country</h3>
      </div>
    
    <form>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="country_name">Country Name</label>
                        <input type="text" class="form-control" id="country_name" name="country_name" placeholder="Enter country name">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="code">Code</label>
                        <input type="text" class="form-control" id="code" name="code" placeholder="Enter code">
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="button" onclick="performStore()" class="btn btn-info">Create</button>
            <a href="{{ route('countries.index') }}" class="btn btn-primary">Go Back</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')

<script>
    function performStore(){
        let formData = new FormData();
        formData.append('country_name',document.getElementById('country_name').value);
        formData.append('code',document.getElementById('code').value);

        store('/cms/admin/countries', formData)
    }
</script>
@endsection