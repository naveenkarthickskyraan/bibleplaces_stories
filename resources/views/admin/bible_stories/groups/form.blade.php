@extends('admin.layout')

@section('content')
@php $item = $item ?? null; @endphp
<div class="container-fluid">
  @if($errors->any())
    <div class="alert mb-3">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
  @endif

  <div class="card"><div class="card-body">
    <h4 class="card-title mb-4">{{ $item ? 'Edit' : 'Add' }} Group</h4>
    <form action="{{ $item ? url('admin/update_bible_story_group/'.$item->id) : url('admin/store_bible_story_group') }}" method="POST">
      @csrf
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Category *</label>
          <select name="category_id" class="form-control" required>
            <option value="">Select category</option>
            @foreach($categories as $c)
              <option value="{{ $c->id }}" {{ old('category_id', $item->category_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-5 mb-3">
          <label class="form-label">Title *</label>
          <input type="text" name="title" class="form-control" value="{{ old('title', $item->title ?? '') }}" placeholder="Kingdom Of Heaven & God's Kingdom" required>
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">Status *</label>
          <select name="status" class="form-control">
            <option value="1" {{ old('status', $item->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('status', $item->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" rows="2" maxlength="500" class="form-control">{{ old('description', $item->description ?? '') }}</textarea>
      </div>
      <button type="submit" class="btn btn-primary">Save</button>
      <a href="{{ url('admin/bible_story_groups') }}" class="btn btn-light">Cancel</a>
    </form>
  </div></div>
</div>
@endsection