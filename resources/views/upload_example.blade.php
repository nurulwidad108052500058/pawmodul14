
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Upload Example</h1>

    <form action="{{ url('/upload-example') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="avatar" class="form-label">Pilih File</label>
            <input
                type="file"
                class="form-control"
                id="avatar"
                name="avatar"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Upload File
        </button>
    </form>
</div>
@endsection
