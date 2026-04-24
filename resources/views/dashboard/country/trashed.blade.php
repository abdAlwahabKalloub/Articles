@extends('dashboard.parent')

@section('Title','Country Recycle Bin')

@section('main_title','Country Recycle Bin')

@section('sub_itle','Recycle Bin')


@section('styles')

@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                
                <div class="card-header">
                    <h3 class="card-title">Recycle Bin</h3>
                    <a href="{{ route('countries_restoreAll') }}" class="btn float-right btn-success ">
                        <i class="fas fa-undo-alt"></i> Restore All
                    </a>

                    <button type="button" onclick="performEmptyBin()" class="btn float-right mr-2 btn-danger">
                        <i class="fas fa-dumpster-fire"></i> Empty Bin
                    </button>

                    <a href="{{ route('countries.index') }}" class="btn btn-primary float-right mr-2">
                        Go Back to Index
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Country Name</th>
                                <th>Code</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($countries as $country)
                            <tr>
                                <td>{{ $country->id }}</td>
                                <td>{{ $country->country_name }}</td>     
                                <td>{{ $country->code }}</td>
                                <td>
                                    
                                    <a href="{{ route('countries_restore', $country->id) }}" class="btn btn-sm btn-success" title="Restore">
                                        <i class="fa fa-undo"></i>
                                    </a>

                                    <button type="button" onclick="performDestroy({{ $country->id }}, this)" class="btn btn-sm btn-danger" title="delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix">
                </div>

            </div>
            </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        function performDestroy(id,reference){
             confirmDestroy('/cms/admin/countries_force/'+id , reference);
        } 

        function performEmptyBin() {
            if (confirm('Are you sure you want to permanently delete ALL items in the bin?')) {
                axios.delete('/cms/admin/countries_emptyBin')
                    .then(function (response) {
                        location.reload(); 
                    })
                    .catch(function (error) {
                        alert("Something went wrong");
                    });
            }
        }
    </script>
@endsection