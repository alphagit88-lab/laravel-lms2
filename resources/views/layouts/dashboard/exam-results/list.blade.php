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


<div class="container pt-2 bg-white rounded mb-4 pb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Exam Results</h3>
        <div>
            <!--<button class="btn btn-primary" onclick="window.location.href='{{ url()->previous() }}'"><i class="fa fa-arrow-left"></i> Back</button>-->
            @if(Auth::user()->isStudent)
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#resultModal"><i class="fa fa-plus"></i> Add New</button>
            @endif
            <button class="btn btn-primary" onclick="window.location.href='{{ route('classes', ['view' => request('class_id')]) }}{{ !Auth::user()->isStudent ? '&students' : '' }}'"><i class="fa fa-school"></i> View Class</button>
        </div>
    </div>
    
    @if(count($examResults) > 0)
        <div class="chart-container mb-3" style="position: relative; height: 300px; width: 100%;">
            <canvas id="examResultsChart"></canvas>

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            @include('layouts.dashboard.exam-results.exam-results-chart-js')
        </div>
    @endif
    
    <div class="table-responsive">
        <table class="table table-bordered" id="resultsTable">
            <thead>
                <tr>
                    @if(!Auth::user()->isStudent)
                        <th>Student Name</th>
                    @endif
                    <th class="text-center">Year</th>
                    <th class="text-center">Term</th>                 
                    <th class="text-center">Marks</th>
                    <th class="text-center">File</th> 
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $result)
                    <tr>
                        @if(!Auth::user()->isStudent)
                            <th class="align-middle">{{ $result->student->name }}</th>
                        @endif
                        <td class="align-middle text-center">{{ $result->year }}</td>
                        <td class="align-middle text-center">{{ $result->term }}</td>
                        <td class="align-middle text-center">{{ $result->marks }}</td>
                        <td class="align-middle text-center">
                            @if($result->file)
                                <a href="{{ url($result->file) }}" target="_blank">View</a>
                            @endif
                        </td>
                        <td class="align-middle text-center">
                            @if(Auth::user()->isStudent)
                                <button type="button" class="btn btn-primary res-edit-button p-0 px-1" data-bs-toggle="modal" data-bs-target="#resulteditModal" data-res-id="{{ $result->id }}"><i class="fa fa-edit" title="Edit"></i></button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


<!--popup-->
<div class="modal fade" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="resultModalLabel">Add New Result</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="ch-ad" action="{{ url('/dashboard/exam-results/add') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <input type="hidden" id="class_id" name="class_id" value="{{ request('class_id') }}">
          
          <div class="mb-3">
            <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="year" name="year" min="2000" max="{{ now()->year }}" step="1" required>
          </div>
          <div class="mb-3">
            <label for="term" class="form-label">Term <span class="text-danger">*</span></label>
            <select class="form-select" id="term" name="term" required>
                <option value="1">Term 1</option>
                <option value="2">Term 2</option>
                <option value="3">Term 3</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="marks" class="form-label">Marks <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="marks" name="marks" required>
          </div>
          <div class="mb-3">
            <label for="file" class="form-label">Upload Scanned Paper <span class="text-danger">*</span></label>
            <input type="file" class="form-control" id="file" name="file" accept=".pdf, image/*" required>
          </div>
          
          <button type="submit" class="btn btn-primary">Create</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!--popup-->
<div class="modal fade" id="resulteditModal" tabindex="-1" aria-labelledby="resulteditModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="resulteditModalLabel">Edit Result</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="cl-ad" action="{{ url('/dashboard/exam-results/edit') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="res_id" name="res_id" value="">
          
          <div class="mb-3">
            <label for="nw_year" class="form-label">Year <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="nw_year" name="nw_year" min="2000" max="{{ now()->year }}" step="1" required>
          </div>
          <div class="mb-3">
            <label for="nw_term" class="form-label">Term <span class="text-danger">*</span></label>
            <select class="form-select" id="nw_term" name="nw_term" required>
                <option value="1">Term 1</option>
                <option value="2">Term 2</option>
                <option value="3">Term 3</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="nw_marks" class="form-label">Marks <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="nw_marks" name="nw_marks" required>
          </div>
          <div class="mb-3">
            <label for="nw_file" class="form-label">Upload Scanned Paper</label>
            <input type="file" class="form-control" id="nw_file" name="nw_file" accept=".pdf, image/*">
          </div>
          
          <button type="submit" class="btn btn-primary">Update</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>

    $(document).on('click', '.res-edit-button', function() {
        let tr = $(this).closest('tr');
    
        let res_id = $(this).data('res-id');
        let nw_year = tr.find('td:eq(0)').text().trim();
        let nw_term = tr.find('td:eq(1)').text().trim();
        let nw_marks = tr.find('td:eq(2)').text().trim();
    
        $('#res_id').val(res_id);
        $('#nw_year').val(nw_year);
        $('#nw_term').val(nw_term);
        $('#nw_marks').val(nw_marks);
    });

</script>