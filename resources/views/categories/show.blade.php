@extends('layouts.app')

@section('content')
<div class="container">
    <h3>{{ $category->nama }} ({{ $category->kode }})</h3>

    <h5 class="mt-4">Master Item dalam kategori ini:</h5>

    <ul>
        @forelse($category->masterItems as $item)
            <li>{{ $item->nama }} ({{ $item->kode }})</li>
        @empty
            <li><i>Belum ada item</i></li>
        @endforelse
    </ul>
    <a href="{{ route('categories.print', $category->id) }}"
    class="btn btn-danger mb-3">
        Download PDF
    </a>


    <a href="{{ route('categories.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
