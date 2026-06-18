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


@if(Auth::user()->isStudent && request()->filled('status'))
<div class="container pt-2 bg-white rounded mb-4 pb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>{{ request('status') == 'pending' ? 'Requested New' : 'Enrolled' }} Classes</h3>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="joinedClasssTable">
            <thead>
                <tr>
                    <th>Subject</th> 
                    <th class="text-center">Day</th>                 
                    <th class="text-center">Start Time</th>
                    <th>Master's Name</th> 
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @if(request('status') == 'pending')
                    @foreach(Auth::user()->class_admissions()->whereNull('approved')->get() as $admission)
                        <tr>
                            <td class="align-middle">{{ $admission->tuition_class->subject }}</td>
                            <td class="align-middle text-center">{{ $admission->tuition_class->day }}</td>
                            <td class="align-middle text-center">{{ \carbon\carbon::parse($admission->tuition_class->start_time)->format('h:i A') }}</td>
                            <td class="align-middle">{{ $admission->tuition_class->master->name }}</td>
                            <td class="align-middle text-center text-primary">Pending Approval</td>
                        </tr>
                    @endforeach
                    
                @else
                    @foreach(Auth::user()->stu_filtered_classes as $j_class)
                        <tr>
                            <td class="align-middle">{{ $j_class->subject }}</td>
                            <td class="align-middle text-center">{{ $j_class->day }}</td>
                            <td class="align-middle text-center">{{ \carbon\carbon::parse($j_class->start_time)->format('h:i A') }}</td>
                            <td class="align-middle">{{ $j_class->master->name }}</td>
                            <td class="align-middle text-center text-success">
                                @if($j_class->paid())
                                    <button class="btn btn-primary p-0 px-1" onclick="window.location.href='{{ route('classes', ['view' => $j_class->id]) }}'" title="View"><i class="fa fa-eye"></i></button>
                                    <button class="btn btn-primary p-0 px-1" onclick="window.location.href='{{ route('exam-results', ['class_id' => $j_class->id]) }}'" title="View"><i class="fa fa-poll"></i></button>
                                @else
                                    <span class="text-danger">Payment Due</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
@endif


@if(!Auth::user()->isStudent || !request('status'))
<div class="container pt-2 bg-white rounded">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>All Classes</h3>
        @if(Auth::user()->isSupAdmin || Auth::user()->isTMaster)
        <div>
		    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#classModal"><i class="fa fa-plus"></i> Add New</button>
        </div>
        @endif
  </div>
    <div class="row mb-4">
        <form class="col-md-2 ms-auto" method="get" action="{{ url()->current() }}">
            @foreach(request()->query() as $key => $value)
                @if ($key !== 'per_page')
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
          <div class="form-group d-flex justify-content-end align-items-center">
            <label for="per_page" class="me-1">Items Per Page:</label>
            <select class="form-control w-44" name="per_page" id="per_page" onchange="this.form.submit()" style="max-width: 45px;">
              <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
              <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
              <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
              <option value="40" {{ request('per_page') == 40 ? 'selected' : '' }}>40</option>
              <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
              <option value="-1" {{ request('per_page') == -1 ? 'selected' : '' }}>All</option>
            </select>
          </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="classsTable">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th class="text-center">Grade</th>
                    <th class="text-center">Medium</th>
                    <th class="text-center">Color</th>
                    <th class="text-center">Day</th>                 
                    <th class="text-center">Start Time</th>
                    <th>Master's Name</th> 
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($classes as $class)
                    <tr>
                        <td class="align-middle">{{ $class->subject }}</td>
                        <td class="align-middle text-center">{{ $class->grade }}</td>
                        <td class="align-middle text-center">{{ $class->medium }}</td>
                        <td class="align-middle text-center">
                            <span class="d-inline-block rounded-circle" style="width: 20px; height: 20px; background-color: {{ $class->color }};" title="{{ $class->color }}"></span>
                        </td>
                        <td class="align-middle text-center">{{ $class->day }}</td>
                        <td class="align-middle text-center">{{ \carbon\carbon::parse($class->start_time)->format('h:i A') }}</td>
                        <td class="align-middle">{{ $class->master->name }}</td>
                        <td class="align-middle text-center">
                            @if(Auth::user()->isSupAdmin || Auth::user()->isTMaster)
                                <button type="button" class="btn btn-primary cl-edit-button p-0 px-1" data-bs-toggle="modal" data-bs-target="#classeditModal" data-st-time="{{ $class->start_time }}" data-color="{{ $class->color }}" data-grade="{{ $class->grade }}" data-cl-id="{{ $class->id }}"><i class="fa fa-edit" title="Edit"></i></button>
                                <button class="btn btn-primary p-0 px-1" onclick="window.location.href='{{ route('classes', ['view' => $class->id, 'students']) }}'" title="View Students"><i class="fa fa-user-graduate"></i></button>
                                <button class="btn btn-primary p-0 px-1" onclick="window.location.href='{{ route('classes', ['view' => $class->id, 'contents']) }}'" title="View Contents"><i class="fa fa-folder-open"></i></button>
                                <button class="btn btn-primary p-0 px-1" onclick="window.location.href='{{ route('exam-results', ['class_id' => $class->id]) }}'" title="View"><i class="fa fa-poll"></i></button>
                            @else
                                <button class="confirm-item btn btn-primary p-0 px-1" data-action="classes/join/{{ $class->id }}"><i class="fa fa-user-plus" title="Request To Join"></i></button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        {{ $classes->appends($_GET)->links('pagination::bootstrap-5') }}
    </div>
</div>

<!--popup-->
<div class="modal fade" id="classModal" tabindex="-1" aria-labelledby="classModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="classModalLabel">Add New Class</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="ch-ad" action="{{ url('/dashboard/classes/add') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          @if(Auth::user()->isSupAdmin)
          <div class="mb-3">
            <label for="master" class="form-label">Master <span class="text-danger">*</span></label>
            <select class="form-select" id="master" name="master" required>
                @foreach($masters as $master)
                    <option value="{{ $master->id }}">{{ $master->name }}</option>
                @endforeach
            </select>
          </div>
          @else
          <input type="hidden" id="master" name="master" value="{{ Auth::user()->id }}">
          @endif
          <div class="mb-3">
            <label for="subject" class="form-label">Subject Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="subject" name="subject" required>
          </div>
          <div class="row mb-3">
              <div class="col-6">
                <label for="grade" class="form-label">Grade <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="grade" name="grade" required>
              </div>
              <div class="col-6">
                <label for="medium" class="form-label">Medium <span class="text-danger">*</span></label>
                <select class="form-select" id="medium" name="medium" required>
                    <option value="Sinhala">Sinhala</option>
                    <option value="English">English</option>
                </select>
              </div>
          </div>
          <div class="row mb-3">
              <div class="col-6">
                <label for="color" class="form-label">Color <span class="text-danger">*</span></label>
                <input type="color" class="form-control form-control-color w-100" id="color" name="color" value="#000000" required>
              </div>
              <div class="col-6">
                <label for="day" class="form-label">Day <span class="text-danger">*</span></label>
                <select class="form-select" id="day" name="day" required>
                    <option value="Sunday">Sunday</option>
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                    <option value="Saturday">Saturday</option>
                </select>
              </div>
          </div>
          <div class="mb-3">
            <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
            <input type="time" class="form-control" id="start_time" name="start_time" required>
          </div>
          
          <button type="submit" class="btn btn-primary">Create</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!--popup-->
<div class="modal fade" id="classeditModal" tabindex="-1" aria-labelledby="classeditModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="classeditModalLabel">Edit Class</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="cl-ad" action="{{ url('/dashboard/classes/edit') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="cl_id" name="cl_id" value="">
          
          <div class="mb-3">
            <label for="nw_subject" class="form-label">Subject Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nw_subject" name="nw_subject" required>
          </div>
          <div class="row mb-3">
              <div class="col-6">
                <label for="nw_grade" class="form-label">Grade <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="nw_grade" name="nw_grade" required>
              </div>
              <div class="col-6">
                <label for="nw_medium" class="form-label">Medium <span class="text-danger">*</span></label>
                <select class="form-select" id="nw_medium" name="nw_medium" required>
                    <option value="Sinhala">Sinhala</option>
                    <option value="English">English</option>
                </select>
              </div>
          </div>
          <div class="row mb-3">
              <div class="col-6">
                <label for="nw_color" class="form-label">Color <span class="text-danger">*</span></label>
                <input type="color" class="form-control form-control-color w-100" id="nw_color" name="nw_color" value="#000000" required>
              </div>
              <div class="col-6">
                <label for="nw_day" class="form-label">Day <span class="text-danger">*</span></label>
                <select class="form-select" id="nw_day" name="nw_day" required>
                    <option value="Sunday">Sunday</option>
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                    <option value="Saturday">Saturday</option>
                </select>
              </div>
          </div>
          <div class="mb-3">
            <label for="nw_start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
            <input type="time" class="form-control" id="nw_start_time" name="nw_start_time" required>
          </div>
          
          <button type="submit" class="btn btn-primary">Update</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>

    $(document).on('click', '.cl-edit-button', function() {
        let tr = $(this).closest('tr');
    
        let cl_id = $(this).data('cl-id');
        let nw_subject = tr.find('td:eq(0)').text().trim();
        let nw_grade = $(this).data('grade');
        let nw_medium = tr.find('td:eq(2)').text().trim();
        let nw_color = $(this).data('color');
        let nw_day = tr.find('td:eq(4)').text().trim();
        let nw_start_time = $(this).data('st-time');
    
        $('#cl_id').val(cl_id);
        $('#nw_subject').val(nw_subject);
        $('#nw_grade').val(nw_grade);
        $('#nw_medium').val(nw_medium);
        $('#nw_color').val(nw_color);
        $('#nw_day').val(nw_day);
        $('#nw_start_time').val(nw_start_time);
    });

</script>
@endif