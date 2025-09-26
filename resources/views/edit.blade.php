@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h4>Edit Barang</h4>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success fade show">{{ session('success') }}</div>
            @endif

            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">ID Barang</label>
                    <input type="text" class="form-control" value="{{ $barang->id }}" disabled>
                </div>

                <div class="mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang" 
                           class="form-control" 
                           value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                </div>

                <div class="mb-3">
                    <label for="satuan" class="form-label">Satuan</label>
                    <input type="text" name="satuan" id="satuan" 
                           class="form-control" 
                           value="{{ old('satuan', $barang->satuan) }}" required>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" name="harga" id="harga" 
                           class="form-control" 
                           value="{{ old('harga', $barang->harga) }}" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" name="stok" id="stok" 
                           class="form-control" 
                           value="{{ old('stok', $barang->stok) }}" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('barang.index') }}" class="btn btn-light ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>

{{-- Auto-hide alert after 10s --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    let alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(() => {
            alert.classList.add('fade');
            alert.classList.remove('show');
            setTimeout(()=> alert.remove(), 500);
        }, 10000);
    }
});
</script>
@endsection
