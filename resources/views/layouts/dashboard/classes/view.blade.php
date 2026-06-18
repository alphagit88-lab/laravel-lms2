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


@if(Auth::user()->isSupAdmin || Auth::user()->isTMaster)

@if(isset($_GET['students']))
<!--student of class view for tuition master and super admin-->
<div class="container pt-2 bg-white rounded">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>View Class Students <b>»</b> {{ $class->subject }} {{ !Auth::user()->isTMaster ? '(' . $class->master->name . ')' : '' }}</h3>
        @if(Auth::user()->isSupAdmin)
        <div>
		    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#classModal"><i class="fa fa-plus"></i> Add Students</button>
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
        <table class="table table-bordered" id="studentsTable">
            <thead>
                <tr>
                    <th>Student's Name</th> 
                    <th class="text-center">Email Address</th>                 
                    <th class="text-center">Phone Number</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($c_students as $c_student)
                    <tr>
                        <td class="align-middle">{{ $c_student->name }}</td>
                        <td class="align-middle text-center">{{ $c_student->email }}</td>
                        <td class="align-middle text-center">{{ $c_student->phone }}</td>
                        <td class="align-middle text-center">
                            <button class="btn btn-primary p-0 px-1" onclick="window.location.href='{{ route('exam-results', ['class_id' => $class->id, 'stu_id' => $c_student->id]) }}'" title="View"><i class="fa fa-poll"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        {{ $c_students->appends($_GET)->links('pagination::bootstrap-5') }}
    </div>
</div>

<!--popup-->
<div class="modal fade" id="classModal" tabindex="-1" aria-labelledby="classModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="classModalLabel">Add Students</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="ch-ad" action="{{ url('/dashboard/classes/add-to-class') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="class" name="class" value="{{ $class->id }}">
          
          <div class="mb-3">
            <label for="master" class="form-label">Students <span class="text-danger">*</span></label>
            <select class="form-select" id="students" name="students[]" multiple required>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>
          </div>
          
          <button type="submit" class="btn btn-primary">Add To Class</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
var students = document.querySelector('#students');

dselect(students, {
    search: true
});
</script>

@elseif(isset($_GET['contents']))
<!--contents of class view for tuition master and super admin-->
<div class="container pt-2 bg-white rounded">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>View Class Contents <b>»</b> {{ $class->subject }} {{ !Auth::user()->isTMaster ? '(' . $class->master->name . ')' : '' }}</h3>
        @if(Auth::user()->isSupAdmin || Auth::user()->isTMaster)
        <div>
		    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#classModal"><i class="fa fa-plus"></i> Add Contents</button>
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
        <table class="table table-bordered" id="studentsTable">
            <thead>
                <tr>
                    <th>Title</th> 
                    <th class="text-center">Scheduled Date</th>                 
                    <th class="text-center">Type</th>
                    <th>Remark</th>
                    <th class="text-center">Available Date</th>
                    <th class="text-center">Available Students</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($class_contents as $content)
                    <tr>
                        <td class="align-middle">{{ $content->title }}</td>
                        <td class="align-middle text-center">{{ $content->date }}</td>
                        <td class="align-middle text-center">{{ $content->type }}</td>
                        <td class="align-middle">{{ $content->remark }}</td>
                        <td class="align-middle text-center">{{ $content->scheduled ? 'Scheduled Date' : 'Always' }}</td>
                        <td class="align-middle text-center">{{ $content->students_arr ? 'Selected Students' : 'All' }}</td>
                        <td class="align-middle text-center">
                            <button type="button" class="btn btn-primary con-edit-button p-0 px-1" data-bs-toggle="modal" data-bs-target="#coneditModal" data-url="{{ $content->url }}" data-con-id="{{ $content->id }}" data-students="{{ $content->students_arr }}" data-scheduled="{{ $content->scheduled }}"><i class="fa fa-edit" title="Edit"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        {{ $class_contents->appends($_GET)->links('pagination::bootstrap-5') }}
    </div>
</div>

<!--add content popup-->
<div class="modal fade" id="classModal" tabindex="-1" aria-labelledby="classModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="classModalLabel">Add Contents</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="co-ad" action="{{ url('/dashboard/classes/add-contents') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="class_id" name="class_id" value="{{ $class->id }}">
          
          <div class="mb-3">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="title" name="title" required>
          </div>
          <div class="mb-3">
            <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="date" name="date" required>
          </div>
          <div class="mb-3">
            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
            <select class="form-select" id="type" name="type" required>
                <option value="URL">URL</option>
                <option value="PDF">PDF</option>
            </select>
          </div>
          
          <div class="mb-3 ad-url">
            <label for="url" class="form-label">URL <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="url" name="url" required>
          </div>
          <div class="mb-3 ad-url">
            <label for="remark" class="form-label">Remark</label>
            <input type="text" class="form-control" id="remark" name="remark">
          </div>
          <div class="mb-3 ad-file">
            <label for="file" class="form-label">Upload File <span class="text-danger">*</span></label>
            <input type="file" class="form-control" id="file" name="file" accept=".pdf,.PDF" required>
          </div>
          
          <div class="mb-3">
            <label for="students" class="form-label">Selected Students (If Limited)</label>
            <select class="form-select" id="students" name="students[]" multiple>
                @foreach($class->students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>
          </div>
          
          <div class="mb-3">
            <input class="form-check-input me-2" type="checkbox" id="scheduled" name="scheduled" value="1">
            <label class="form-check-label" for="scheduled">Available For Scheduled Date</label>
          </div>
          
          <button type="submit" class="btn btn-primary">Add</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!--edit content popup-->
<div class="modal fade" id="coneditModal" tabindex="-1" aria-labelledby="coneditModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="classModalLabel">Edit Contents</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="co-ad" action="{{ url('/dashboard/classes/edit-contents') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="con_id" name="con_id" value="">
          
          <div class="mb-3">
            <label for="nw_title" class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nw_title" name="nw_title" required>
          </div>
          <div class="mb-3">
            <label for="nw_date" class="form-label">Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="nw_date" name="nw_date" required>
          </div>
          <div class="mb-3">
            <label for="nw_type" class="form-label">Type <span class="text-danger">*</span></label>
            <select class="form-select" id="nw_type" name="nw_type" required>
                <option value="URL">URL</option>
                <option value="PDF">PDF</option>
            </select>
          </div>
          
          <div class="mb-3 ed-url">
            <label for="nw_url" class="form-label">URL <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nw_url" name="nw_url" required>
          </div>
          <div class="mb-3 ed-url">
            <label for="remark" class="form-label">Remark</label>
            <input type="text" class="form-control" id="nw_remark" name="nw_remark">
          </div>
          <div class="mb-3 ed-file">
            <label for="nw_file" class="form-label">Upload File <span class="text-danger">*</span></label>
            <input type="file" class="form-control" id="nw_file" name="nw_file" accept=".pdf,.PDF" required>
          </div>
          
          <div class="mb-3">
            <label for="nw_students" class="form-label">Selected Students (If Limited)</label>
            <select class="form-select" id="nw_students" name="nw_students[]" multiple>
                @foreach($class->students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>
          </div>
          
          <div class="mb-3">
            <input class="form-check-input me-2" type="checkbox" id="nw_scheduled" name="nw_scheduled" value="1">
            <label class="form-check-label" for="nw_scheduled">Available For Scheduled Date</label>
          </div>
          
          <button type="submit" class="btn btn-primary">Update</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
var students = document.querySelector('#students');
var nw_students = document.querySelector('#nw_students');

dselect(students, {
    search: true
});

dselect(nw_students, {
    search: true
});

function ad_type_changed(){
    var sel_type = $('#type').val();
    
    if(sel_type == "URL"){
        $('.ad-url').show();
        $('#url').prop('required', true);
        
        $('.ad-file').hide();
        $('#file').prop('required', false);
    } else if (sel_type == "PDF"){
        $('.ad-file').show();
        $('#file').prop('required', true);
        
        $('.ad-url').hide();
        $('#url').prop('required', false);
    }
}
ad_type_changed();
$('#type').change(ad_type_changed);


function ed_type_changed(){
    var sel_type = $('#nw_type').val();
    
    if(sel_type == "URL"){
        $('.ed-url').show();
        $('#nw_url').prop('required', true);
        
        $('.ed-file').hide();
        $('#nw_file').prop('required', false);
    } else if (sel_type == "PDF"){
        $('.ed-file').show();
        $('#nw_file').prop('required', true);
        
        $('.ed-url').hide();
        $('#nw_url').prop('required', false);
    }
}
ed_type_changed();
$('#nw_type').change(ed_type_changed);


$('.con-edit-button').click( function(){
    $('#con_id').val($(this).data('con-id'));
    $('#nw_scheduled').prop('checked', ($(this).data('scheduled') ? true : false));

    var tr = $(this).closest('tr');

    var nw_title = tr.find('td:eq(0)').text();
    var nw_date = tr.find('td:eq(1)').text();
    var nw_type = tr.find('td:eq(2)').text();
    var nw_remark = tr.find('td:eq(3)').text();

    $('#nw_title').val(nw_title);
    $('#nw_date').val(nw_date);
    $('#nw_type').val(nw_type);
    ed_type_changed();
    $('#nw_remark').val(nw_remark);
    
    if(nw_type == 'URL'){
        $('#nw_url').val($(this).data('url'));
    }
    
    var student_arr = $(this).data('students');
    student_arr && student_arr.forEach(stu_id => {
        $('#nw_students').parent().find(`[data-dselect-value="${stu_id}"]`).trigger('click');
    });
});
</script>

@endif

@else
<!--view for student-->
<div class="container pt-2 bg-white rounded shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h3>View Class <b>»</b> {{ $class->subject }} ({{ $class->master->name }}) <b>»</b> {{ isset($_GET['month']) ? \Carbon\Carbon::parse($_GET['month'])->format('F Y') : now()->format('F Y') }}</h3>
        @if(Auth::user()->isSupAdmin)
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#classModal">
            <i class="fa fa-plus"></i> Add Students
        </button>
        @endif
    </div>

    <div class="row mb-4">
        <div class="col-md-2">
            <input type="month" class="form-control monthInput" value="{{ isset($_GET['month']) ? $_GET['month'] : '' }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary filterButton">Filter</button>
            <button class="btn btn-primary filter-reset">Reset</button>
        </div>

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

    @if($class_contents->isEmpty())
        <div class="alert alert-warning text-center">No class contents available for this month.</div>
    @else
        <div class="accordion" id="classContentsAccordion">
            @foreach($class_contents as $date => $contents)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading-{{ Str::slug($date) }}">
                        <button class="accordion-button py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ Str::slug($date) }}" aria-expanded="false" aria-controls="collapse-{{ Str::slug($date) }}">
                            <strong>{{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</strong>
                        </button>
                    </h2>
                    <div id="collapse-{{ Str::slug($date) }}" class="accordion-collapse collapse show" aria-labelledby="heading-{{ Str::slug($date) }}">
                        <div class="accordion-body py-0 pb-1">
                            @foreach($contents as $content)
                                <div class="d-flex align-items-center border-bottom py-2">
                                    <div class="d-flex flex-wrap align-items-center gap-3 flex-grow-1">
                                        <span class="badge bg-secondary">{{ $content->type }}</span>
                                        <h6 class="mb-0">{{ $content->title }}</h5>
                                        @if($content->remark)
                                            <span class="badge text-secondary border border-primary copy-text">{{ $content->remark }}</span>
                                        @endif
                                    </div>
                                    <button class="btn btn-outline-primary py-1" onclick="window.open('{{ $content->type == 'PDF' ? url('') . $content->url : $content->url }}', '_blank')">
                                        <i class="fa fa-book-open"></i> Open
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-4 d-flex justify-content-center">
        {{ $class_contents->appends($_GET)->links('pagination::bootstrap-5') }}
    </div>
</div>

<script>
$('.filterButton').click(function() {
    let currentUrl = new URL(window.location.href);
    let params = new URLSearchParams(currentUrl.search);
    
    var month = $('.monthInput').val();
    
    if(month != ''){
        params.set('month', month);
    } else {
        params.delete('month');
    }
            
    params.delete('page');
    
    currentUrl.search = params.toString();
    window.location.href = currentUrl.toString();
});
    
$('.filter-reset').click(function() {
    let currentUrl = new URL(window.location.href);
    let params = new URLSearchParams(currentUrl.search);
    
    params.delete('month');
    params.delete('page');
            
    currentUrl.search = params.toString();
    window.location.href = currentUrl.toString();
});
</script>

@endif