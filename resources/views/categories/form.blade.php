@extends('layouts.app')

@section('content')
<div class="container">
<form method="POST"
 action="{{ isset($category) ? route('categories.update',$category->id) : route('categories.store') }}">
    @csrf
    @isset($category) @method('PUT') @endisset

    <div class="form-group">
        <label>Kode</label>
        <input type="text" name="kode" class="form-control"
               value="{{ $category->kode ?? '' }}" required>
    </div>

    <div class="form-group mt-2">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control"
               value="{{ $category->nama ?? '' }}" required>
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
</div>
@endsection
