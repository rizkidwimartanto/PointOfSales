@extends('template_layout.template')
@section('content')
    <div class="flex-grow-1 p-4">
        <h3 class="mb-3">Kasir</h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form id="formBarang" class="row g-3 mb-3">
            <div class="col-md-4">
                <input type="text" name="Kode_Barang" id="Kode_Barang" class="form-control" placeholder="Kode Barang">
            </div>
            <div class="col-md-2">
                <input type="number" name="jumlah" id="jumlah" class="form-control" placeholder="Jumlah"
                    min="1">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-success" id="tambahBarang">Tambah</button>
            </div>
        </form>

        <form action="{{ route('kasir.store') }}" method="POST" id="formTransaksi">
            @csrf
            <table class="table table-bordered" id="tabelBelanja">
                <thead class="table-danger">
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <input type="hidden" name="items_json" id="items_json">
        </form>
    </div>
    <script>
        $(document).ready(function() {
            $('#profile').click(function() {
                $('#view_profile').toggle();
            });
        });
    </script>
@endsection
