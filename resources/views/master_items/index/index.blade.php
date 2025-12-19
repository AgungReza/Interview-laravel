@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- MENU ATAS --}}
            <div class="form-group mb-2 d-flex gap-2">
                <a href="{{ url('master-items/form/new') }}"
                   class="btn btn-secondary">
                    + Master Items Baru
                </a>

                {{-- TOMBOL DOWNLOAD --}}
                <a href="{{ route('master-items.download') }}"
                   class="btn btn-success">
                    Download Excel
                </a>
            </div>

            <div class="card">
                <div class="card-header">Daftar Master Items</div>

                <div class="card-body">
                    @include('master_items.index.filter')
                    @include('master_items.index.table')
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('js')
@include('master_items.index.js')
@endsection
