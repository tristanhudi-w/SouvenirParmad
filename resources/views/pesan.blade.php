@extends('layouts.app')

@section('title', 'Form Pesanan')

@section('content')
<div class="container py-4">
    <h3>Form Pesanan Souvenir</h3>

    @if (empty($provinsi))
        <div class="alert alert-warning">
            Daftar provinsi tidak dapat dimuat. Periksa koneksi internet, lalu muat ulang halaman.
        </div>
    @endif

    <form>
        <div class="mb-3">
            <label class="form-label">Nama penerima</label>
            <input type="text" name="nama" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Provinsi</label>
            <select id="provinsi" name="provinsi" class="form-select">
                <option value="">Pilih provinsi</option>
                @foreach ($provinsi as $p)
                    <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kota / Kabupaten</label>
            <select id="kota" name="kota" class="form-select">
                <option value="">Pilih kota</option>
            </select>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('provinsi').addEventListener('change', async function () {
    const kota = document.getElementById('kota');
    kota.innerHTML = '<option value="">Memuat...</option>';

    if (!this.value) {
        kota.innerHTML = '<option value="">Pilih kota</option>';
        return;
    }

    try {
        const res = await fetch('/pesan/kota/' + this.value);
        const data = await res.json();
        kota.innerHTML = '<option value="">Pilih kota</option>';
        data.forEach(k => kota.add(new Option(k.name, k.id)));
    } catch (e) {
        kota.innerHTML = '<option value="">Gagal memuat kota</option>';
    }
});
</script>
@endpush