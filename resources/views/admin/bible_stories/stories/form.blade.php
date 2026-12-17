@extends('admin.layout')

@section('content')
@php $item = $item ?? null; @endphp
<div class="container-fluid">
  @if($errors->any())
    <div class="alert mb-3">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
  @endif

  <div class="card"><div class="card-body">
    <h4 class="card-title mb-4">{{ $item ? 'Edit' : 'Add' }} Story</h4>
    <form action="{{ $item ? url('admin/update_bible_story/'.$item->id) : url('admin/store_bible_story') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Group *</label>
          <select name="group_id" class="form-control" required>
            <option value="">Select group</option>
            @foreach($groups as $g)
              <option value="{{ $g->id }}" {{ old('group_id', $item->group_id ?? '') == $g->id ? 'selected' : '' }}>
                {{ $g->category->name ?? '' }} - {{ $g->title }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Title *</label>
          <input type="text" name="title" class="form-control" value="{{ old('title', $item->title ?? '') }}" placeholder="The Parable Of The Sower" required>
        </div>
        <div class="col-md-2 mb-3">
          <label class="form-label">Bible Reference</label>
          <input type="text" name="bible_reference" class="form-control" value="{{ old('bible_reference', $item->bible_reference ?? '') }}" placeholder="Matthew 13:1–23">
        </div>
        <div class="col-md-2 mb-3">
          <label class="form-label">Status *</label>
          <select name="status" class="form-control">
            <option value="1" {{ old('status', $item->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('status', $item->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Short Description</label>
        <textarea name="short_description" rows="2" maxlength="500" class="form-control">{{ old('short_description', $item->short_description ?? '') }}</textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Image {{ $item ? '' : '*' }}</label>
        <input type="file" name="image" accept="image/*" class="form-control" {{ $item ? '' : 'required' }}>
        @if($item && $item->image) <img src="{{ asset($item->image) }}" width="140" class="mt-2" style="border-radius:6px"> @endif
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Video URL</label>
          <input type="text" name="video_url" class="form-control" value="{{ old('video_url', $item->video_url ?? '') }}" placeholder="https://...mp4">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Audio URL</label>
          <input type="text" name="audio_url" class="form-control" value="{{ old('audio_url', $item->audio_url ?? '') }}" placeholder="https://...mp3">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Origin</label>
        <textarea name="origin" rows="4" class="form-control">{{ old('origin', $item->origin ?? '') }}</textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Story</label>
        <textarea name="story" rows="12" class="form-control">{{ old('story', $item->story ?? '') }}</textarea>
      </div>

      <button type="submit" class="btn btn-primary">Save</button>
      <a href="{{ url('admin/bible_stories') }}" class="btn btn-light">Cancel</a>
    </form>
  </div></div>
</div>
@endsection