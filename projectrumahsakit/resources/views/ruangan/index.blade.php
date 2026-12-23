    @extends('template')

    @section('content')
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold">CRUD Ruangan</h2>
                    <div>
                        <a class="btn btn-primary me-2" href="{{ route('welcome') }}">Back To Home</a>
                        <a class="btn btn-success" href="{{ route('ruangan.create') }}">Input Ruangan</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Pencarian -->
        <form action="{{ route('ruangan.index') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan kode, nama, atau lokasi ruangan..." value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">Cari</button>
            </div>
        </form>

        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-striped table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="50">ID</th>
                        <th>Kode Ruangan</th>
                        <th>Nama Ruangan</th>
                        <th>Daya Tampung</th>
                        <th>Lokasi</th>
                        <th width="200">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ruangan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kodeRuangan }}</td>
                        <td>{{ $item->namaRuangan }}</td>
                        <td>{{ $item->dayaTampung }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>
                            <form action="{{ route('ruangan.destroy', $item->id) }}" method="POST" class="d-inline">
                                <a class="btn btn-info btn-sm" href="{{ route('ruangan.show', $item->id) }}">Show</a>
                                <a class="btn btn-primary btn-sm" href="{{ route('ruangan.edit', $item->id) }}">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Data tidak ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $ruangan->links() }}
        </div>
    </div>

    @endsection
