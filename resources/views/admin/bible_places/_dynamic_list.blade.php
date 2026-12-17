@php
  $items = old($name, $value ? preg_split('/\r\n|\r|\n/', $value) : ['']);
  if (empty($items)) $items = [''];
@endphp

<div class="dynamic-list mb-3">
  <label class="form-label">{{ $label }}</label>
  <div class="dl-rows">
    @foreach($items as $item)
      <div class="input-group mb-2 dl-row">
        <input type="text" name="{{ $name }}[]" class="form-control" value="{{ $item }}">
        <button type="button" class="btn btn-danger dl-remove" title="Remove">&minus;</button>
      </div>
    @endforeach
  </div>
  <button type="button" class="btn btn-sm btn-success dl-add">+ Add</button>
</div>