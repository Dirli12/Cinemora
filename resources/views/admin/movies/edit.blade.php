@extends('layouts.admin')
@section('title', 'Edit Film')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-4">Edit Film: {{ $movie->title }}</h6>
            <form action="{{ route('admin.movies.update', $movie) }}" method="POST">
                @csrf @method('PUT')
                @include('admin.movies._form')
                <button class="btn btn-primary mt-3">Update</button>
                <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-secondary mt-3 ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
