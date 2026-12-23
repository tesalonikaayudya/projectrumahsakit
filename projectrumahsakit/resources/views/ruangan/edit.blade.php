@extends('template')

@section('content')

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <h2>Edit Data Ruangan</h2>
            <a class="btn btn-secondary" href="{{ route('ruangan.index') }}">Kembali</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <strong>Whoops!</strong> Terjadi kesalahan saat input data.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="kodeRuangan" class="form-label"><strong>Kode Ruangan</strong></label>
                        <input type="text" id="kodeRuangan" name="kodeRuangan" class="form-control" value="{{ $ruangan->kodeRuangan }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label for="namaRuangan" class="form-label"><strong>Nama Ruangan</strong></label>
                        <input type="text" id="namaRuangan" name="namaRuangan" class="form-control" value="{{ $ruangan->namaRuangan }}">
                    </div>

                    <div class="col-md-6">
                        <label for="dayaTampung" class="form-label"><strong>Daya Tampung</strong></label>
                        <input type="number" id="dayaTampung" name="dayaTampung" class="form-control" value="{{ $ruangan->dayaTampung }}">
                    </div>

                    <div class="col-md-6">
                        <label for="lokasi" class="form-label"><strong>Lokasi</strong></label>
                        <input type="text" id="lokasi" name="lokasi" class="form-control" value="{{ $ruangan->lokasi }}">
                    </div>

                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
