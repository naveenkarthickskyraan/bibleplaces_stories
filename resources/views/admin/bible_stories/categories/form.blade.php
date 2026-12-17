@extends('admin.layout')

@section('content')
@php $item = $item ?? null; @endphp
<div class="container-fluid">
  @if($errors->any())
    <div class="alert mb-3">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
  @endif

  <div class="card"><div class="card-body">
    <h4 class="card-title mb-4">{{ $item ? 'Edit' : 'Add' }} Category</h4>
    <form action="{{ $item ? url('admin/update_bible_story_category/'.$item->id) : url('admin/store_bible_story_category') }}"
          method="POST" enctype="multipart/form-data">
      @csrf
      <div class="row">
        <div class="col-md-8 mb-3">
          <label class="form-label">Name *</label>
          <input type="text" name="name" class="form-control" value="{{ old('name', $item->name ?? '') }}" placeholder="Parables Of Jesus" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Status *</label>
          <select name="status" class="form-control">
            <option value="1" {{ old('status', $item->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('status', $item->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Image {{ $item ? '' : '*' }}</label>
        <input type="file" name="image" accept="image/*" class="form-control" {{ $item ? '' : 'required' }}>
        @if($item && $item->image) <img src="{{ asset($item->image) }}" width="120" class="mt-2" style="border-radius:6px"> @endif
      </div>
      <button type="submit" class="btn btn-primary">Save</button>
      <a href="{{ url('admin/bible_story_categories') }}" class="btn btn-light">Cancel</a>
    </form>
  </div></div>
</div>
@endsection