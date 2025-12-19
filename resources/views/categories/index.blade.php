@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">+ Kategori</a>

    <table class="table table-bordered">
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
        @foreach($categories as $c)
        <tr>
            <td>{{ $c->kode }}</td>
            <td>{{ $c->nama }}</td>
            <td>
                <a href="{{ route('categories.show',$c->id) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('categories.edit',$c->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('categories.destroy',$c->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus kategori?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
