@extends('dashboard.parent')

@section('Title','Edit Category')

@section('main_title','Edit Category')

@section('sub_itle','Edit category')


@section('styles')

@endsection

@section('content')
   <div class="card card-outline card-primary">
      <div class="card-header">
        <h3 class="card-title">Edit data of category</h3>
      </div>
    
    <form>
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="name">category Name</label>
                    <input type="text" 
                    class="form-control" 
                    id="name" 
                    name="name" 
                    placeholder="Enter category name"
                    value="{{ $categories->name }}"
                    required>
                </div>

                <div class="form-group col-md-6"> 
                    <label for="code">status</label>
                    <input type="text" 
                    class="form-control"
                    id="status" 
                    name="status" 
                    placeholder="select status"
                    value="{{ $categories->status }}"
                    required>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-6">
                    <label for="code">description</label>
                    <input type="text" 
                    class="form-control"
                    id="description" 
                    name="description" 
                    placeholder="Enter description"
                    value="{{ $categories->description }}"
                    required>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="button" onclick="performUpdate({{ $categories->id }})" class="btn btn-info">Save changes</button>
            <a href="{{ route('categories.index') }}" type="submit" class="btn btn-primary">Go Back</a>
        </div>
        
    </form>
</div>
@endsection

@section('scripts')

<script>
    function performUpdate(id){
        let formData = new FormData();

        formData.append('name',document.getElementById('name').value);
        formData.append('status',document.getElementById('status').value);
        formData.append('description',document.getElementById('description').value);

        storeRoute('/cms/admin/categories_update/'+id, formData)
    }
</script>
@endsection