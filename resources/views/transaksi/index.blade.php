@extends('template_layout.template')

@section('content')
    <div class="flex-grow-1 p-4">
        <h3 class="mb-3">Transaksi</h3>

        <h5 class="mb-3">Daftar Transaksi</h5>
        <table class="table table-bordered">
            <thead class="table-danger">
                <tr>
                    <th>Tanggal</th>
                    <th>Total Barang</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksi as $item)
                    <tr>
                        <td>{{ $item->Tanggal }}</td>
                        <td>{{ $item->Total_Barang }}</td>
                        <td>Rp{{ number_format($item->Total_Harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
