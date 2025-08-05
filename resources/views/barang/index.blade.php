@extends('template_layout.template')

@section('content')
<div class="flex-grow-1 p-4">
    <h3 class="mb-3">Daftar Barang</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-danger">
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barang as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->Kode_Barang }}</td>
                    <td>{{ $item->Nama_Barang }}</td>
                    <td>Rp{{ number_format($item->Harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada barang</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <hr>

    <h5>Tambah Barang</h5>
    <form action="{{ route('barang.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="Kode_Barang">Kode Barang</label>
            <input type="text" name="Kode_Barang" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="Nama_Barang">Nama Barang</label>
            <input type="text" name="Nama_Barang" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="Harga">Harga</label>
            <input type="number" name="Harga" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Tambah Barang</button>
    </form>
</div>
@endsection
