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

<div class="container pt-2 bg-white rounded">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Audio Tracks</h2>
        <div>
		    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal"><i class="fa fa-plus"></i> Add New</button>
        </div>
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
        <table class="table table-bordered" id="categorysTable">
            <thead>
                <tr>
                    <th>Audio Name</th> 
                    <th class="text-center">Route Name</th>
                    <th class="text-center">Audio URL</th>
                    <th class="text-center">Order</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categorys as $category)
                    <tr>
                        <td class="align-middle">{{ $category->name }}</td>
                        <td class="align-middle text-center">{{ $category->channel?->name }}</td>
                        <td class="align-middle text-center">{{ $category->file }}</td>
                        <td class="align-middle text-center">{{ $category->order_no }}</td>
                        <td class="align-middle text-center">
                            <button type="button" class="btn btn-primary cat-edit-button p-0 px-1" data-bs-toggle="modal" data-bs-target="#categoryeditModal" data-cat-id="{{ $category->id }}" data-ch-id="{{ $category->channel->id }}"><i class="fa fa-edit"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        {{ $categorys->appends($_GET)->links('pagination::bootstrap-5') }}
    </div>
</div>

<!--popup-->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="categoryModalLabel">Add New Audio</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="cat-ad" action="{{ url('/dashboard/categories/add') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label for="channel_id" class="form-label">Route <span class="text-danger">*</span></label>
            <select class="form-select" id="channel_id" name="channel_id" required>
                @foreach($channels as $channel)
                    <option value="{{ $channel->id }}">{{ $channel->name }}</option>
                @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="name" class="form-label">Audio Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>
          <div class="mb-3">
            <label for="file" class="form-label">Audio File (mp3) <span class="text-danger">*</span></label>
            <input type="file" class="form-control" id="file" name="file" accept=".mp3" required>
          </div>
          <div class="mb-3">
            <label for="order_no" class="form-label">Order <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="order_no" name="order_no" required>
          </div>
          <button type="submit" class="btn btn-primary">Create</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!--popup-->
<div class="modal fade" id="categoryeditModal" tabindex="-1" aria-labelledby="categoryeditModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="categoryeditModalLabel">Edit Audio</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="cat-ad" action="{{ url('/dashboard/categories/edit') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="cat_id" name="cat_id" value="">
          <div class="mb-3">
            <label for="nw_channel_id" class="form-label">Route <span class="text-danger">*</span></label>
            <select class="form-select" id="nw_channel_id" name="nw_channel_id" required>
                @foreach($channels as $channel)
                    <option value="{{ $channel->id }}">{{ $channel->name }}</option>
                @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="nw_name" class="form-label">Audio Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nw_name" name="nw_name" required>
          </div>
          <div class="mb-3">
            <label for="nw_file" class="form-label">Audio File <span class="text-danger">*</span></label>
            <input type="file" class="form-control" id="nw_file" name="nw_file" accept=".mp3" required>
          </div>
          <div class="mb-3">
            <label for="nw_order_no" class="form-label">Order <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="nw_order_no" name="nw_order_no" required>
          </div>
          <button type="submit" class="btn btn-primary">Update</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>

    $(document).on('click', '.cat-edit-button', function() {

        $('#cat_id').val($(this).data('cat-id'));
        $('#nw_channel_id').val($(this).data('ch-id'));

        var tr = $(this).closest('tr');

        var nw_name = tr.find('td:eq(0)').text();
        var nw_order_no = tr.find('td:eq(3)').text();

        $('#nw_name').val(nw_name);
        $('#nw_order_no').val(nw_order_no);
    });

</script>