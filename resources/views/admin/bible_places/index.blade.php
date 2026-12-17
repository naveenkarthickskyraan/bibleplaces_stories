@extends('admin.layout')

@section('content')
<div class="container-fluid">
  <div class="breadcrumb p-2">
    <span class="breadcrumb-item"><i class="dripicons-home"></i> Home</span>
    <span class="breadcrumb-item active">Bible Places</span>
  </div>

  @if(session('message')) <div class="alert-success mb-3">{{ session('message') }}</div> @endif
  @if(session('error'))   <div class="alert mb-3">{{ session('error') }}</div> @endif

  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between mb-3">
        <h4 class="card-title">Bible Places</h4>
        <a href="{{ url('admin/add_bible_place') }}" class="btn btn-primary">+ Add Bible Place</a>
      </div>

      <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
          <input type="text" name="search" class="form-control" placeholder="Search places..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
          <select name="testament" class="form-control">
            <option value="">All Testaments</option>
            <option value="old" {{ request('testament') == 'old' ? 'selected' : '' }}>Old Testament</option>
            <option value="new" {{ request('testament') == 'new' ? 'selected' : '' }}>New Testament</option>
          </select>
        </div>
        <div class="col-md-2"><button class="btn btn-secondary">Filter</button></div>
      </form>

      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead>
            <tr>
              <th>#</th><th>Image</th><th>Title</th><th>Description</th>
              <th>Testament</th><th>Order</th><th>Status</th><th width="150">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($places as $place)
              <tr>
                <td>{{ $place->id }}</td>
                <td>@if($place->image)<img src="{{ asset($place->image) }}" width="60" height="45" style="object-fit:cover;border-radius:4px">@endif</td>
                <td>{{ $place->title }}</td>
                <td>{{ \Illuminate\Support\Str::limit($place->short_description, 70) }}</td>
                <td>{{ $place->testament == 'old' ? 'Old Testament' : 'New Testament' }}</td>
                <td>{{ $place->sort_order }}</td>
                <td>
                  <span class="badge {{ $place->status ? 'bg-success' : 'bg-danger' }}">{{ $place->status ? 'Active' : 'Inactive' }}</span>
                </td>
                <td>
                  <a href="{{ url('admin/edit_bible_place/'.$place->id) }}" class="btn btn-sm btn-info">Edit</a>
                  <form action="{{ url('admin/delete_bible_place/'.$place->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Delete this place?')">
                    @csrf
                    <button class="btn btn-sm btn-danger">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center">No Bible places found</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {{ $places->links() }}
    </div>
  </div>
</div>
@endsection