@extends('dashboard.parent')

@section('Title','Show Category')

@section('main_title','Show Category details')

@section('sub_itle','Show category')


@section('styles')

@endsection

@section('content')
   <div class="card card-outline card-primary">
      <div class="card-header">
        <h3 class="card-title">Show data of category</h3>
      </div>
    
    <form>
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="name">category Name</label>
                    <input type="text" 
                    class="form-control" 
                    id="name" disabled
                    name="name" 
                    placeholder="Enter category name"
                    value="{{ $categories->name }}"
                    required>
                </div>

                <div class="form-group col-md-6">
                    <label for="status">status</label>
                    <input type="text" 
                    class="form-control"
                    id="status" disabled
                    name="status" 
                    placeholder="Enter status"
                    value="{{ $categories->status }}"
                    required>
                </div>
            </div>


            <div class="row">
                <div class="form-group col-md-12">
                    <label for="description">description</label>
                    <input type="text" 
                    class="form-control"
                    id="description" disabled
                    name="description" 
                    placeholder="Enter description"
                    value="{{ $categories->description }}"
                    required>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <a href="{{ route('countries.index') }}" class="btn btn-primary">Go Back</a>
        </div>
        
    </form>
</div>
@endsection

@section('scripts')

@endsection