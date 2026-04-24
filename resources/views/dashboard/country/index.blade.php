@extends('dashboard.parent')

@section('Title','Country')

@section('main_title','Index Country')

@section('sub_itle','Index Country')


@section('styles')

@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                
                <div class="card-header">
                    <h3 class="card-title">Country Table</h3>
                    <a href="{{ route('countries.create') }}" class="btn btn-primary float-right">
                        Create new country
                    </a>

                    <a href="{{ route('countries_trashed') }}" class="btn btn-danger  mr-4 float-right">
                        Recycle Bin
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Country Name</th>
                                <th>Code</th>
                                <th>Number of cities</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($countries as $country)
                            <tr>
                                <td>{{ $country->id }}</td>
                                <td>{{ $country->country_name }}</td>     
                                <td>{{ $country->code }}</td>
                                <td><span class="badge bg-info">{{ $country->cities_count }}</span></td>
                                <td>
                                    <a href="{{ route('countries.show', $country->id) }}" class="btn btn-sm btn-info" title="show">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('countries.edit', $country->id) }}" class="btn btn-sm btn-success" title="edit">
                                        <i class="fa fa-edit"></i>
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
                    {{ $countries->links() }}
                </div>

            </div>
            </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        function performDestroy(id,reference){
             confirmDestroy('/cms/admin/countries/'+id , reference);
        } 
    </script>
@endsection