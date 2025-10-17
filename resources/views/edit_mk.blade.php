@extends('layout.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">Edit Mata Kuliah</h2>

    {{-- Notifikasi sukses atau error --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('mata-kuliah.update', $mk->id) }}" method="POST" class="border rounded p-4 bg-light shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
            <input type="text" id="nama_mk" name="nama_mk" 
                   class="form-control" 
                   value="{{ old('nama_mk', $mk->nama_mk) }}" required>
        </div>

        <div class="mb-3">
            <label for="sks" class="form-label">Jumlah SKS</label>
            <input type="number" id="sks" name="sks" 
                   class="form-control" 
                   value="{{ old('sks', $mk->sks) }}" required min="1" max="6">
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ url('/mata-kuliah') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
