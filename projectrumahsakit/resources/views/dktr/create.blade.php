@extends('template')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <h2>Tambah Dokter Baru</h2>
            <a class="btn btn-secondary" href="{{ route('dktr.index') }}">Kembali</a>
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
            <form action="{{ route('dktr.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="idDokter" class="form-label"><strong>ID Dokter</strong></label>
                        <input type="text" id="idDokter" name="idDokter" class="form-control" placeholder="ID DOKTER">
                    </div>

                    <div class="col-md-6">
                        <label for="namaDokter" class="form-label"><strong>Nama Dokter</strong></label>
                        <input type="text" id="namaDokter" name="namaDokter" class="form-control" placeholder="NAMA DOKTER">
                    </div>

                    <div class="col-md-6">
                        <label for="tanggalLahir" class="form-label"><strong>Tanggal Lahir</strong></label>
                        <input type="date" id="tanggalLahir" name="tanggalLahir" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label for="spesialisasi" class="form-label"><strong>Spesialisasi</strong></label>
                        <select id="spesialisasi" class="form-select" name="spesialisasi">
                            <option selected>- Pilih Spesialisasi -</option>
                            <option value="Poli Umum">Poli Umum</option>
                            <option value="Poli Anak">Poli Anak</option>
                            <option value="Poli Gigi">Poli Gigi</option>
                            <option value="Poli Mata">Poli Mata</option>
                            <option value="Poli Kulit">Poli Kulit</option>
                            <option value="Poli Penyakit Dalam">Poli Penyakit Dalam</option>
                            <option value="Poli Konseling">Poli Konseling</option>
                            <option value="Poli Saraf">Poli Saraf</option>
                            <option value="Poli THT">Poli THT</option>
                            <option value="Poli Bedah">Poli Bedah</option>
                            <option value="Poli Paru">Poli Paru</option>
                            <option value="Poli Jantung">Poli Jantung</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="lokasiPraktik">Lokasi Praktik</label>
                        <select name="lokasiPraktik" class="form-control" required>
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach($ruangan as $r)
                                <option value="{{ $r->namaRuangan }}">{{ $r->namaRuangan }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="col-md-6">
                        <label for="jamPraktik" class="form-label"><strong>Jam Praktik</strong></label>
                        <input type="time" id="jamPraktik" name="jamPraktik" class="form-control">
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
