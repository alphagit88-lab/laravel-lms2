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
        <h3>My Profile</h3>
    </div>
    <form id="user-form" class="col-md-6 m-auto" action="{{ url('/dashboard/my-profile/edit') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf
        
        <input type="hidden" name="u_id" value="{{ $user->id }}">
        <input type="hidden" id="role" name="role" value="{{ $user->role }}">
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}">
            </div> 
        </div>
        <div class="row mb-3 stud-field">
            <div class="col-md-12">
                <label for="birthday" class="form-label">Birthday <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="birthday" name="birthday" value="{{ $user->user_metas?->birthday }}" required>
            </div> 
        </div>
        <div class="row mb-3 stud-field">
            <div class="col-md-12">
                <label for="role" class="form-label">Medium <span class="text-danger">*</span></label>
                <select class="form-select" id="medium" name="medium" required>
                    <option value="" {{ !$user->user_metas?->medium ? 'selected' : '' }}>- Select Medium -</option>
                    <option value="Sinhala" {{ $user->user_metas?->medium == 'Sinhala' ? 'selected' : '' }}>Sinhala</option>
                    <option value="English" {{ $user->user_metas?->medium == 'English' ? 'selected' : '' }}>English</option>
                </select> 
            </div> 
        </div>
        <div class="row mb-3 stud-field">
            <div class="col-md-12">
                <label for="grade" class="form-label">Grade <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="grade" name="grade" value="{{ $user->user_metas?->grade }}" required>
            </div> 
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="phone" name="phone" value="{{ $user->phone }}">
            </div> 
        </div>
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password">
            </div> 
        </div>        
        <div class="row mb-3 stud-field">
            <div class="col-md-12">
                <label for="school" class="form-label">School</label>
                <input type="text" class="form-control" id="school" name="school" value="{{ $user->user_metas?->school }}">
            </div> 
        </div>
        <div class="row mb-3 stud-field">
            <div class="col-md-12">
                <label for="guardian" class="form-label">Guardian</label>
                <input type="text" class="form-control" id="guardian" name="guardian" value="{{ $user->user_metas?->guardian }}">
            </div> 
        </div>
        
        <div class="mb-4 d-flex justify-content-between">
            <div>
				<label for="prof_pic" class="form-label">Profile Picture (512px * 512px)</label>
                <input type="file" class="form-control" id="prof_pic" name="prof_pic" accept=".jpeg,.jpg,.png">
			</div>
            <div class="col-md-6">
                <div class="text-center">
                    <h6>Curent Picture</h6>
                    <img src="{{ url($user->prof_pic ?? 'img/pp-placeholder.png') }}" class="rounded shadow m-auto" style="max-width:50%; height:auto;">
                </div>
            </div>
        </div>
        
        <button type="submit" id="frm_submit" class="btn btn-primary mt-2">Update</button>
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