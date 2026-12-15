@extends('layouts.admin')
@section('title', 'Data Menu Dessert')
@section('content')
<div class="panel">
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.dessert.create') }}" class="btn btn-green">Tambah data</a>
        <a href="{{ route('admin.dessert.pdf') }}" class="btn btn-line">Export PDF</a>
    </div>
    <div class="table-responsive">
        <table id="tbl" class="table table-hover align-middle w-100">
            <thead>
                <tr><th>No</th><th>ID</th><th>Gambar</th><th>Nama Dessert</th><th>Komposisi</th><th>Harga</th><th>Kategori</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @foreach($desserts as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>D{{ str_pad($d->id_dessert, 3, '0', STR_PAD_LEFT) }}</td>
                    <td><img src="{{ $d->gambar_url }}" class="thumb-sm" alt="{{ $d->nama_dessert }}"></td>
                    <td class="fw-semibold">{{ $d->nama_dessert }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($d->komposisi, 60) }}</td>
                    <td data-order="{{ $d->harga }}">{{ $d->harga_rupiah }}</td>
                    <td>{{ $d->kategori }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.dessert.show', $d) }}" class="btn btn-sm btn-info text-white">Detail</a>
                        <a href="{{ route('admin.dessert.edit', $d) }}" class="btn btn-sm btn-success">Edit</a>
                        <form action="{{ route('admin.dessert.destroy', $d) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus {{ e($d->nama_dessert) }}? Data tidak bisa dikembalikan.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>
$('#tbl').DataTable({
    columnDefs: [{ orderable: false, targets: [2, 7] }],
    language: {
        search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
        infoEmpty: 'Belum ada data', zeroRecords: 'Data tidak ditemukan', emptyTable: 'Belum ada data dessert',
        paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
    }
});
</script>
@endpush
