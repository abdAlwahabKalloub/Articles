@extends('dashboard.parent')

@section('Title','Article')

@section('main_title','Index Article')

@section('sub_itle','Index article')


@section('styles')

@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                
                <div class="card-header">
                    <h3 class="card-title">article Table</h3>
                    <a href="{{ route('articles.create') }}" class="btn btn-primary float-right">
                        <!-- <i class="fas fa-plus"></i> Create new article -->
                        Create new article
                    </a>

                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>image</th>
                                <th>article title</th>
                                <th>short description</th> 
                                <th>category</th>
                                <th>auther</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($articles as $article)
                            <tr>
                                <td>{{ $article->id }}</td>
                                <td>
                                    <img class="img-circle img-bordered-sm" src="{{asset('storage/images/article/'. $article->image)}}" 
                                    width="50" height="50" alt="User image">
                                </td>
                                <td>{{ $article->title }}</td>     
                                <td>{{ $article->short_description }}</td>
                                <td>{{ $article->category->name ?? "" }}</td>
                                <td>{{ $article->auther->user->first_name . ' ' . $article->auther->user->last_name ?? "" }}</td>
                                
                                <td>
                                    <a href="{{ route('articles.show', $article->id) }}" class="btn btn-sm btn-info" title="show">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-sm btn-success" title="edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    
                                        <button type="button" onclick="performDestroy({{ $article->id }}, this)" class="btn btn-sm btn-danger" title="delete">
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
                    {{ $articles->links() }}
                </div>

            </div>
            </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        function performDestroy(id,reference){
             confirmDestroy('/cms/admin/articles/'+id , reference);
        } 
    </script>
@endsection