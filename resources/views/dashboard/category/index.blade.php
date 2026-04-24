@extends('dashboard.parent')

@section('Title', 'Category')

@section('main_title', 'Index Category')

@section('sub_itle', 'Index category')


@section('styles')

@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline card-primary">

                    <div class="card-header">
                        <h3 class="card-title">category Table</h3>
                        <a href="{{ route('categories.create') }}" class="btn btn-primary float-right">
                            Create new category
                        </a>

                    </div>

                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Category Name</th>
                                    <th>Status</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td>{{ $category->id }}</td>
                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->status }}</td>
                                        <td>{{ $category->description }}</td>
                                        <td>
                                            <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-info"
                                                title="show">
                                                <i class="fa fa-eye"></i>
                                            </a>

                                            <a href="{{ route('categories.edit', $category->id) }}"
                                                class="btn btn-sm btn-success" title="edit">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <button type="button" onclick="performDestroy({{ $category->id }}, this)"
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
                        {{ $categories->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function performDestroy(id, reference) {
            confirmDestroy('/cms/admin/categories/' + id, reference);
        } 
    </script>
@endsection