@extends('dashboard.parent')

@section('Title','Auther')

@section('main_title','Index Auther')

@section('sub_itle','Index auther')


@section('styles')

@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                
                <div class="card-header">
                    <h3 class="card-title">auther Table</h3>
                    <a href="{{ route('authers.create') }}" class="btn btn-primary float-right">
                        Create new auther
                    </a>

                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>First name</th>
                                <th>Last name</th>
                                <th>email</th>
                                <th>City</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($authers as $auther)
                            <tr>
                                <td>{{ $auther->id ?? ""}}</td>
                                <td>
                                    <img class="img-circle img-bordered-sm" src="{{asset('storage/images/auther/'. $auther->user->image ?? " ")}}" 
                                    width="50" height="50" alt="User image">
                                </td>
                                <td>{{ $auther->user->first_name ?? ""}}</td>
                                <td>{{ $auther->user->last_name ?? ""}}</td>
                                <td>{{ $auther->email ?? ""}}</td>
                                <td><span class="badge bg-info">{{ $auther->user->city->city_name ?? "" }}</td>
                                <td>
                                    <a href="{{ route('authers.show', $auther->id) }}" class="btn btn-sm btn-info" title="show">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('authers.edit', $auther->id) }}" class="btn btn-sm btn-success" title="edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    
                                        <button type="button" onclick="performDestroy({{ $auther->id }}, this)" class="btn btn-sm btn-danger" title="delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix">
                    {{ $authers->links() }}
                </div>

            </div>
            </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        function performDestroy(id,reference){
             confirmDestroy('/cms/admin/authers/'+id , reference);
        } 
    </script>
@endsection