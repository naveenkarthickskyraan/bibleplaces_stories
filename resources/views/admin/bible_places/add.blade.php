@extends('admin.layout')

@section('content')
<div class="container-fluid">
  <div class="breadcrumb p-2">
    <span class="breadcrumb-item"><i class="dripicons-home"></i> Home</span>
    <span class="breadcrumb-item">Bible Places</span>
    <span class="breadcrumb-item active">Add</span>
  </div>

  @if($errors->any())
    <div class="alert mb-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <div class="card"><div class="card-body">
    <h4 class="card-title mb-4">Add Bible Place</h4>
    <form action="{{ url('admin/store_bible_place') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @include('admin.bible_places._form')
    </form>
  </div></div>
</div>
@endsection