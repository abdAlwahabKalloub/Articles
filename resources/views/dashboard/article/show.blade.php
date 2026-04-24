@extends('dashboard.parent')

@section('Title','Show Article')

@section('main_title','Show Article details')

@section('sub_itle','Show article')


@section('styles')

@endsection

@section('content')
   <div class="card card-outline card-primary">
      <div class="card-header">
        <h3 class="card-title">Show data of article</h3>
      </div>
    
    <form>
        <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="title">article title</label>
                        <input type="text" class="form-control" id="title" name="title" disabled
                        value="{{ $articles->title }}" placeholder="Enter article title">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="short_description">short description</label>
                        <input type="text" class="form-control" id="short_description" name="short_description" disabled
                        value="{{ $articles->short_description }}" placeholder="Enter short description">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="full-description">full description</label>
                        <input type="text" class="form-control" id="full-description" name="full-description" disabled
                        value="{{ $articles->full_description }}" placeholder="Enter full description">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="image">select image</label>
                        <input type="file" class="form-control" id="image" name="image" disabled
                        accept="image/*" placeholder="select image">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="full-description">category</label>
                         <select class="form-control select2" id="category_id" name="category_id" style="width: 100%;" disabled>
                                @foreach ($categories as $category)
                                    <option @if($articles->id == $categories->category_id) selected @endif value="{{ $category->id ?? ""}}">
                                        {{ $category->name ?? ""}}</option>
                                @endforeach
                            </select>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="image">Auther</label>
                        <select class="form-control select2" id="auther_id" name="auther_id" style="width: 100%;" disabled>
                                @foreach ($authers as $auther)
                                    <option @if($articles->id == $authers->auther_id) selected @endif value="{{ $auther->id ?? ""}}">
                                        {{ $auther->first_name ?? ""}}</option>
                                @endforeach
                            </select>
                    </div>
                </div>

            </div>

        <div class="card-footer">
            <a href="{{ route('articles.index') }}" class="btn btn-primary">Go Back</a>
        </div>
        
    </form>
</div>
@endsection

@section('scripts')

@endsection