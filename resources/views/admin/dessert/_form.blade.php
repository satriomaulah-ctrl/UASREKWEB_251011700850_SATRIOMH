@php $d = $dessert ?? null; @endphp
<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-3">
            <label class="form-label" for="nama_dessert">Nama dessert</label>
            <input type="text" id="nama_dessert" name="nama_dessert" value="{{ old('nama_dessert', $d->nama_dessert ?? '') }}" class="form-control @error('nama_dessert') is-invalid @enderror">
            @error('nama_dessert')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="komposisi">Komposisi</label>
            <textarea id="komposisi" name="komposisi" rows="3" class="form-control @error('komposisi') is-invalid @enderror" placeholder="Contoh: Red Velvet Sponge, Cream Cheese, Nougat">{{ old('komposisi', $d->komposisi ?? '') }}</textarea>
            @error('komposisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" min="0" value="{{ old('harga', $d->harga ?? '') }}" class="form-control @error('harga') is-invalid @enderror">
                @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                    <option value="">Pilih kategori</option>
                    @foreach(\App\Models\Dessert::KATEGORI as $k)
                        <option value="{{ $k }}" @selected(old('kategori', $d->kategori ?? '') === $k)>{{ $k }}</option>
                    @endforeach
                </select>
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <label class="form-label" for="gambar">Gambar</label>
        <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.@if($d) Kosongkan jika tidak ingin mengganti.@endif</div>
        <img id="preview" src="{{ $d ? $d->gambar_url : '' }}" class="img-fluid mt-3 {{ $d ? '' : 'd-none' }}" alt="Pratinjau gambar">
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-green">Simpan</button>
    <a href="{{ route('admin.dessert.index') }}" class="btn btn-line">Batal</a>
</div>
@push('scripts')
<script>
document.getElementById('gambar').addEventListener('change', e => {
    const f = e.target.files[0], img = document.getElementById('preview');
    if (f) { img.src = URL.createObjectURL(f); img.classList.remove('d-none'); }
});
</script>
@endpush
