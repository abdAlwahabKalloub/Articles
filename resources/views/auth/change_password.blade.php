@extends('dashboard.parent')

@section('Title','Change password')

@section('main_title','Change password')

@section('sub_itle','Change password')


@section('content')

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Change Password</h3>
    </div>
    <form id="changePasswordForm">
        <div class="card-body">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" class="form-control" id="current_password" placeholder="Current Password">
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" class="form-control" id="password" placeholder="Enter new password">
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" class="form-control" id="password_confirmation" placeholder="Re-enter new password">
            </div>
        </div>
        <div class="card-footer">
            <button type="button" onclick="updatePassword()" class="btn btn-primary">Change Password</button>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function updatePassword() {
        axios.post("{{ route('dashboard.password.update') }}", {
            current_password: document.getElementById('current_password').value,
            password: document.getElementById('password').value,
            password_confirmation: document.getElementById('password_confirmation').value
        })
        .then(function (response) {
            Swal.fire({
                icon: 'success',
                title: response.data.title,
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                location.reload(); 
            });
        })
        .catch(function (error) {
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: error.response.data.title
            });
        });
    }
</script>
@endsection