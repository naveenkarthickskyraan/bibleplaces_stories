@php $p = $place ?? null; @endphp

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Title *</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $p->title ?? '') }}" required>
  </div>
  <div class="col-md-3 mb-3">
    <label class="form-label">Testament *</label>
    <select name="testament" class="form-control" required>
      <option value="old" {{ old('testament', $p->testament ?? 'old') == 'old' ? 'selected' : '' }}>Old Testament</option>
      <option value="new" {{ old('testament', $p->testament ?? '') == 'new' ? 'selected' : '' }}>New Testament</option>
    </select>
  </div>
  {{-- <div class="col-md-3 mb-3">
    <label class="form-label">Sort Order</label>
    <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $p->sort_order ?? 0) }}">
  </div> --}}
</div>

<div class="mb-3">
  <label class="form-label">Short Description *</label>
  <textarea name="short_description" rows="2" maxlength="500" class="form-control" required>{{ old('short_description', $p->short_description ?? '') }}</textarea>
</div>

<div class="mb-3">
  <label class="form-label">Image {{ $p ? '' : '*' }}</label>
  <input type="file" name="image" accept="image/*" class="form-control" {{ $p ? '' : 'required' }}>
  @if($p && $p->image)
    <img src="{{ asset($p->image) }}" width="140" class="mt-2" style="border-radius:6px">
  @endif
</div>

<div class="mb-3">
  <label class="form-label">Overview</label>
  <textarea name="overview" rows="6" class="form-control">{{ old('overview', $p->overview ?? '') }}</textarea>
</div>

<div class="row">
  <div class="col-md-4">
    @include('admin.bible_places._dynamic_list', ['name' => 'key_events', 'label' => 'Key Events for This Place', 'value' => $p->key_events ?? ''])
  </div>
  <div class="col-md-4">
    @include('admin.bible_places._dynamic_list', ['name' => 'key_people', 'label' => 'Key People', 'value' => $p->key_people ?? ''])
  </div>
  <div class="col-md-4">
    @include('admin.bible_places._dynamic_list', ['name' => 'books', 'label' => 'Books', 'value' => $p->books ?? ''])
  </div>
</div>

<div class="mb-3">
  <label class="form-label">Status</label>
  <select name="status" class="form-control">
    <option value="1" {{ old('status', $p->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
    <option value="0" {{ old('status', $p->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
  </select>
</div>

<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ url('admin/bible_places') }}" class="btn btn-light">Cancel</a>


<script>
document.addEventListener('click', function (e) {
  // + Add
  if (e.target.classList.contains('dl-add')) {
    const wrap = e.target.closest('.dynamic-list');
    const rows = wrap.querySelector('.dl-rows');
    const clone = rows.lastElementChild.cloneNode(true);
    clone.querySelector('input').value = '';
    rows.appendChild(clone);
    clone.querySelector('input').focus();
  }

  // − Remove
  if (e.target.classList.contains('dl-remove')) {
    const rows = e.target.closest('.dl-rows');
    const row = e.target.closest('.dl-row');
    if (rows.children.length > 1) {
      row.remove();
    } else {
      row.querySelector('input').value = '';   // keep at least one box
    }
  }
});
</script>