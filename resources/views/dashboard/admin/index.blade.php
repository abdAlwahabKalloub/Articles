@extends('dashboard.parent')

@section('Title','Admin')

@section('main_title','Index Admin')

@section('sub_itle','Index admin')


@section('styles')

@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                
                <div class="card-header">
                    <h3 class="card-title">Admin Table</h3>
                    <a href="{{ route('admins.create') }}" class="btn btn-primary float-right">
                        Create new admin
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
                            @foreach ($admins as $admin)
                            <tr>
                                <td>{{ $admin->id ?? ""}}</td>
                                <td>
                                    <img class="img-circle img-bordered-sm" src="{{asset('storage/images/admin/'. $admin->user->image)}}" 
                                    width="50" height="50" alt="User image">
                                </td>
                                <td>{{ $admin->user->first_name ?? ""}}</td>
                                <td>{{ $admin->user->last_name ?? ""}}</td>
                                <td>{{ $admin->email ?? ""}}</td>
                                <td><span class="badge bg-info">{{ $admin->user->city->city_name ?? "" }}</td>
                                <td>
                                    <a href="{{ route('admins.show', $admin->id) }}" class="btn btn-sm btn-info" title="show">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('admins.edit', $admin->id) }}" class="btn btn-sm btn-success" title="edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    
                                        <button type="button" onclick="performDestroy({{ $admin->id }}, this)" class="btn btn-sm btn-danger" title="delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix">
                    {{ $admins->links() }}
                </div>

            </div>
            </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        function performDestroy(id,reference){
             confirmDestroy('/cms/admin/admins/'+id , reference);
        } 
    </script>
@endsection