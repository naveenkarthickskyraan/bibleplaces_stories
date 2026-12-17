@extends('admin.layout')

@section('content')
<div class="container-fluid">
  @if(session('message')) <div class="alert-success mb-3">{{ session('message') }}</div> @endif
  @if(session('error'))   <div class="alert mb-3">{{ session('error') }}</div> @endif

  <div class="card"><div class="card-body">
    <div class="d-flex justify-content-between mb-3">
      <h4 class="card-title">Bible Story Groups</h4>
      <a href="{{ url('admin/add_bible_story_group') }}" class="btn btn-primary">+ Add Group</a>
    </div>
    <div class="table-responsive">
      <table class="table table-bordered table-striped js-datatable" style="width:100%">
        <thead style="background:#162133; color:#fff;">
          <tr><th>ID</th><th>Category</th><th>Title</th><th>Description</th><th>Stories</th><th>Status</th><th width="160">Action</th></tr>
        </thead>
        <tbody>
          @foreach($items as $i)
            <tr>
              <td>{{ $i->id }}</td>
              <td>{{ $i->category->name ?? '-' }}</td>
              <td>{{ $i->title }}</td>
              <td>{{ \Illuminate\Support\Str::limit($i->description, 60) }}</td>
              <td>{{ $i->stories_count }}</td>
              <td><span class="badge {{ $i->status ? 'bg-success' : 'bg-danger' }}">{{ $i->status ? 'Active' : 'Inactive' }}</span></td>
              <td>
                <a href="{{ url('admin/edit_bible_story_group/'.$i->id) }}" class="btn btn-sm btn-info">Edit</a>
                <form action="{{ url('admin/delete_bible_story_group/'.$i->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this group?')">
                  @csrf <button class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div></div>
</div>
@endsection