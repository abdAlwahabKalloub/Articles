@extends('dashboard.parent')

@section('Title','Edit Article')

@section('main_title','Edit Article')

@section('sub_itle','Edit article')


@section('styles')

@endsection

@section('content')
<div class="container-fluid">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Edit article</h3>
        </div>
        
        <form id="create-form">
             <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="title">article title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                        value="{{ $articles->title }}" placeholder="Enter article title">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="short_description">short description</label>
                        <input type="text" class="form-control" id="short_description" name="short_description" 
                        value="{{ $articles->short_description }}" placeholder="Enter short description">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="full-description">full description</label>
                        <input type="text" class="form-control" id="full-description" name="full-description" 
                        value="{{ $articles->full_description }}" placeholder="Enter full description">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="image">select image</label>
                        <input type="file" class="form-control" id="image" name="image" 
                        accept="image/*" placeholder="select image">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="full-description">category</label>
                         <select class="form-control select2" id="category_id" name="category_id" style="width: 100%;">
                                @foreach ($categories as $category)
                                    <option @if($category->id == $articles->category_id) selected @endif value="{{ $category->id ?? ""}}">
                                        {{ $category->name ?? ""}}</option>
                                     </option>
                                @endforeach
                            </select>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="image">Auther</label>
                        <select class="form-control select2" id="auther_id" name="auther_id" style="width: 100%;">
                                @foreach ($authers as $auther)
                                    <option @if($auther->id == $articles->auther_id) selected @endif value="{{ $auther->id ?? ""}}">
                                        {{ $auther->user->first_name . ' ' . $auther->user->last_name?? ""}}</option>
                                     </option>
                                @endforeach
                            </select>
                    </div>
                </div>

            </div>

            <div class="card-footer">
                <button type="button" onclick="performUpdate({{ $articles->id }})" class="btn btn-info">save changes</button>
                <a href="{{ route('articles.index') }}" type="submit" class="btn btn-primary">Go Back</a>
        </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')

<script>
    function performUpdate(id){
        let formData = new FormData();

        formData.append('title',document.getElementById('title').value);
        formData.append('short_description',document.getElementById('short_description').value);
        formData.append('full_description',document.getElementById('full_description').value);
        formData.append('image',document.getElementById('image').files[0]);
        formData.append('category_id',document.getElementById('category_id').value);
        formData.append('auther_id',document.getElementById('auther_id').value);

        storeRoute('/cms/admin/articles_update/'+id, formData);
    }
</script>
@endsection