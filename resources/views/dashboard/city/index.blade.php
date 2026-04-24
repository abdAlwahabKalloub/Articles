@extends('dashboard.parent')

@section('Title','city')

@section('main_title','Index city')

@section('sub_itle','Index city')


@section('styles')

@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                
                <div class="card-header">
                    <h3 class="card-title">city Table</h3>
                    <a href="{{ route('cities.create') }}" class="btn btn-primary float-right">
                        <!-- <i class="fas fa-plus"></i> Create new city -->
                        Create new city
                    </a>

                    <a href="{{ route('cities_trashed') }}" class="btn btn-danger  mr-4 float-right">
                        Recycle Bin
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
                                    <a href="{{ route('cities.show', $city->id) }}" class="btn btn-sm btn-info" title="show">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('cities.edit', $city->id) }}" class="btn btn-sm btn-success" title="edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    
                                        <button type="button" onclick="performDestroy({{ $city->id }}, this)" class="btn btn-sm btn-danger" title="delete">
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
                    {{ $cities->links() }}
                </div>

            </div>
            </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        function performDestroy(id,reference){
             confirmDestroy('/cms/admin/cities/'+id , reference);
        } 
    </script>
@endsection