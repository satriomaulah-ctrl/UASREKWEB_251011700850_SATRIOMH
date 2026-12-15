<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#222}
    h2{margin:0;text-align:center}
    p.sub{text-align:center;margin:2px 0 14px;color:#555}
    hr{border:0;border-top:2px solid #222;margin:8px 0 14px}
    table{width:100%;border-collapse:collapse}
    th{background:#2B3016;color:#fff;padding:6px;border:1px solid #2B3016;text-align:left}
    td{padding:6px;border:1px solid #bbb;vertical-align:middle}
    img{width:50px;height:50px}
    .r{text-align:right}
</style>
</head>
<body>
<h2>LAPORAN DATA MENU DESSERT</h2>
<p class="sub">Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>
<hr>
<table>
    <thead>
        <tr><th>No</th><th>ID</th><th>Gambar</th><th>Nama Dessert</th><th>Komposisi</th><th>Kategori</th><th class="r">Harga</th></tr>
    </thead>
    <tbody>
    @forelse($desserts as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>D{{ str_pad($d->id_dessert, 3, '0', STR_PAD_LEFT) }}</td>
            <td>@if(file_exists(storage_path('app/public/'.$d->gambar)))<img src="{{ storage_path('app/public/'.$d->gambar) }}">@endif</td>
            <td>{{ $d->nama_dessert }}</td>
            <td>{{ $d->komposisi }}</td>
            <td>{{ $d->kategori }}</td>
            <td class="r">{{ $d->harga_rupiah }}</td>
        </tr>
    @empty
        <tr><td colspan="7" style="text-align:center">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
<p>Total data: {{ $desserts->count() }}</p>
</body>
</html>
