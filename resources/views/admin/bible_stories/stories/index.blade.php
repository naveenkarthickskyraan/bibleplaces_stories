@extends('admin.layout')

@section('content')
<div class="container-fluid">
  @if(session('message')) <div class="alert-success mb-3">{{ session('message') }}</div> @endif
  @if(session('error'))   <div class="alert mb-3">{{ session('error') }}</div> @endif

  <div class="card"><div class="card-body">
    <div class="d-flex justify-content-between mb-3">
      <h4 class="card-title">Bible Stories</h4>
      <a href="{{ url('admin/add_bible_story') }}" class="btn btn-primary">+ Add Story</a>
    </div>
    <div class="table-responsive">
      <table class="table table-bordered table-striped js-datatable" style="width:100%">
        <thead style="background:#162133; color:#fff;">
          <tr><th>ID</th><th>Image</th><th>Title</th><th>Reference</th><th>Category / Group</th><th>Status</th><th width="160">Action</th></tr>
        </thead>
        <tbody>
          @foreach($items as $i)
            <tr>
              <td>{{ $i->id }}</td>
              <td>@if($i->image)<img src="{{ asset($i->image) }}" width="60" height="45" style="object-fit:cover;border-radius:4px">@endif</td>
              <td>{{ $i->title }}</td>
              <td>{{ $i->bible_reference }}</td>
              <td>{{ $i->group->category->name ?? '-' }} / {{ $i->group->title ?? '-' }}</td>
              <td><span class="badge {{ $i->status ? 'bg-success' : 'bg-danger' }}">{{ $i->status ? 'Active' : 'Inactive' }}</span></td>
              <td>
                <a href="{{ url('admin/edit_bible_story/'.$i->id) }}" class="btn btn-sm btn-info">Edit</a>
                <form action="{{ url('admin/delete_bible_story/'.$i->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this story?')">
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