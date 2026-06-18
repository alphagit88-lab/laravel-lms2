@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h3>Add New User</h3>
        <button class="btn btn-primary" onclick="window.location.href='{{ route('users', ['list']) }}'"><i class="fa fa-arrow-left"></i> Back To List</button>
    </div>
    <form id="user-form" class="col-md-6 m-auto" action="{{ url('/dashboard/users/add') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf

        <div class="row mb-3">
            <div class="col-md-12">
                <label for="role" class="form-label">User Role <span class="text-danger">*</span></label>
                <select class="form-select" id="role" name="role" required>
                    @if(Auth::user()->isSupAdmin)
                        <option value="3">Tuition Master</option>
                    @endif
                    <option value="5">Student</option>
                </select> 
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email">
            </div> 
        </div>
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="phone" name="phone">
            </div> 
        </div>
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password" name="password">
            </div> 
        </div>

        <div class="row mb-3 stud-field">
            <div class="col-md-12">
                <label for="grade" class="form-label">Grade</label>
                <input type="text" class="form-control" id="grade" name="grade">
            </div> 
        </div>
        <div class="row mb-3 stud-field">
            <div class="col-md-12">
                <label for="school" class="form-label">School</label>
                <input type="text" class="form-control" id="school" name="school">
            </div> 
        </div>
        <div class="row mb-3 stud-field">
            <div class="col-md-12">
                <label for="birthday" class="form-label">Birthday</label>
                <input type="date" class="form-control" id="birthday" name="birthday">
            </div> 
        </div>
        <div class="row mb-3 stud-field">
            <div class="col-md-12">
                <label for="guardian" class="form-label">Guardian</label>
                <input type="text" class="form-control" id="guardian" name="guardian">
            </div> 
        </div>
        
        <button type="submit" id="frm_submit" class="btn btn-primary">Create</button>
    </form>
</div>


<script>

function role_changed(){
    if($('#role').val() == 5){
        $('.stud-field').show();
    } else {
        $('.stud-field').hide();
    }
}
role_changed();

$('#role').change(role_changed);

</script>