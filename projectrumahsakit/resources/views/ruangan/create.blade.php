@extends('template')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <h2>Tambah Ruangan Baru</h2>
            <a class="btn btn-secondary" href="{{ route('ruangan.index') }}">Kembali</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <strong>Whoops!</strong> Ada kesalahan dalam input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <form action="{{ route('ruangan.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="kodeRuangan" class="form-label"><strong>Kode Ruangan</strong></label>
                        <input type="text" id="kodeRuangan" name="kodeRuangan" class="form-control" placeholder="Masukkan Kode Ruangan">
                    </div>

                    <div class="col-md-6">
                        <label for="namaRuangan" class="form-label"><strong>Nama Ruangan</strong></label>
                        <input type="text" id="namaRuangan" name="namaRuangan" class="form-control" placeholder="Masukkan Nama Ruangan">
                    </div>

                    <div class="col-md-6">
                        <label for="dayaTampung" class="form-label"><strong>Daya Tampung</strong></label>
                        <input type="number" id="dayaTampung" name="dayaTampung" class="form-control" placeholder="Masukkan Daya Tampung">
                    </div>

                    <div class="col-md-6">
                        <label for="lokasi" class="form-label"><strong>Lokasi</strong></label>
                        <input type="text" id="lokasi" name="lokasi" class="form-control" placeholder="Masukkan Lokasi Ruangan">
                    </div>

                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
