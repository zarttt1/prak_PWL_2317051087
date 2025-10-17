@extends('layout.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">Daftar Mata Kuliah</h2>

    {{-- 🔔 Alert sukses atau error --}}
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

    {{-- Tombol Tambah Data --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('mata-kuliah.create') }}" class="btn btn-primary">
            + Tambah Mata Kuliah
        </a>
    </div>

    {{-- Tabel Data Mata Kuliah --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 100px;">Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th style="width: 80px;">SKS</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $mk)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $mk->kode }}</td>
                        <td>{{ $mk->nama_mk }}</td>
                        <td class="text-center">{{ $mk->sks }}</td>
                        <td class="text-center">
                            <a href="{{ route('mata-kuliah.edit', $mk->id) }}" class="btn btn-warning btn-sm">
                                ✏️ Edit
                            </a>

                            <form action="{{ route('mata-kuliah.destroy', $mk->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada data mata kuliah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
