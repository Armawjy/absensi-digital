@extends('layouts.app')

@section('title', 'Import Data Siswa')

@section('content_header')
    <h1 class="fw-bold text-primary mb-4">Import Data Siswa</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.siswa.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="file" class="form-label">Pilih File Excel (.xlsx / .csv)</label>
                <input type="file" name="file" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-upload me-1"></i> Upload & Import
            </button>
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@stop
