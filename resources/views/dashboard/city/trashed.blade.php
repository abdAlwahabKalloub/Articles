@extends('dashboard.parent')

@section('Title', 'city Recycle Bin')

@section('main_title', 'city Recycle Bin')

@section('sub_itle', 'Recycle Bin')


@section('styles')

@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline card-primary">

                    <div class="card-header">
                        <h3 class="card-title">Recycle Bin</h3>

                        <a href="{{ route('cities_restoreAll') }}" class="btn float-right btn-success ">
                            <i class="fas fa-undo-alt"></i> Restore All
                        </a>

                        <button type="button" onclick="performEmptyBin()" class="btn float-right mr-2 btn-danger">
                            <i class="fas fa-dumpster-fire"></i> Empty Bin
                        </button>

                        <a href="{{ route('cities.index') }}" class="btn btn-primary mr-2 float-right">
                            Go Back to Index
                        </a>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>City Name</th>
                                    <th>Street</th>
                                    <th>Country name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cities as $city)
                                    <tr>
                                        <td>{{ $city->id }}</td>
                                        <td>{{ $city->city_name }}</td>
                                        <td>{{ $city->street }}</td>
                                        <td>{{ $city->country->country_name ?? "" }}</td>
                                        <td>
                                            <a href="{{ route('cities_restore', $city->id) }}" class="btn btn-sm btn-info"
                                                title="Restore">
                                                <i class="fa fa-undo"></i>
                                            </a>

                                            <button type="button" onclick="performDestroy({{ $city->id }}, this)"
                                                class="btn btn-sm btn-danger" title="delete">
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
        function performDestroy(id, reference) {
            confirmDestroy('/cms/admin/cities_force/' + id, reference);
        } 

         function performEmptyBin() {
            if (confirm('Are you sure you want to permanently delete ALL items in the bin?')) {
                axios.delete('/cms/admin/cities_emptyBin')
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