@extends('auths.header')

@section('auth')
    @include('auths.sidebar')
    <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
        @include('auths.nav')
        <div class="container-fluid py-4">



            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header pb-0">
                            <div class="row">
                                <div class="col-lg-10">
                                    <h6>Data Perkebunan</h6>
                                </div>
                                @if (session('jabatan') === 'owner')
                                    <div class="col-lg-2" style="float: left">
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#myModal">
                                            + Data
                                        </button>

                                        <!-- Modal itu sendiri -->
                                        <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel"
                                            aria-hidden="true">
                                            <div class="modal-dialog scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="myModalLabel">Input Data Perkebunan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Tutup"></button>
                                                    </div>
                                                    <div class="modal-body scrollable">
                                                        <form role="form" method="POST"
                                                            action="{{ route('owner.simpankebun') }}"
                                                            enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="mb-3">
                                                                <label>Nama Perkebunan</label>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Masukan Nama Perkebunan" required
                                                                    name="nama" id="nama">
                                                                @error('nama')
                                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class="mb-3">
                                                                <label>Alamat</label>
                                                                <textarea type="text" rows="7" class="form-control" placeholder="Masukan Alamat" required name="alamat"
                                                                    id="alamat"></textarea>
                                                                @error('alamat')
                                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class="mb-3">
                                                                <label>Status</label>
                                                                <select class="form-select" name="status" id="status"
                                                                    required>
                                                                    <option value="">Pilih Status</option>
                                                                    <option value="Aktif">Aktif</option>
                                                                    <option value="NonAktif">NonAktif</option>
                                                                </select>
                                                                @error('status')
                                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                            </div>
                        </div>
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead class="text-center">
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                No</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                Nama Kebun</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Alamat</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Status</th>
                                            <th class="text-secondary opacity-7">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($perkebunans as $index => $perkebunan)
                                            <tr>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $index + 1 }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $perkebunan->nama_perkebunan }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $perkebunan->alamat }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $perkebunan->status->jenis_status ?? 'Tidak Ada' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="javascript:;" class="btn btn-warning font-weight-bold text-xs"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal{{ $perkebunan->id_perkebunan }}">
                                                        Edit
                                                    </a>&nbsp;
                                                    <form
                                                        action="{{ route('owner.hapuskebun', $perkebunan->id_perkebunan) }}"
                                                        method="POST" style="display:inline;"
                                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="btn btn-danger font-weight-bold text-xs"
                                                            data-toggle="tooltip" data-original-title="Edit user">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </td>

                                            </tr>
                                            <div class="modal fade" id="editModal{{ $perkebunan->id_perkebunan }}"
                                                tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog scrollable">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="myModalLabel">Edit Data
                                                                Perkebunan
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                        </div>
                                                        <div class="modal-body scrollable">
                                                            <form role="form" method="POST"
                                                                action="{{ route('owner.updatekebun', $perkebunan->id_perkebunan) }}"
                                                                enctype="multipart/form-data">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="mb-3">
                                                                    <label>Nama Perkebunan</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Masukan Nama Perkebunan" required
                                                                        name="nama"
                                                                        value="{{ $perkebunan->nama_perkebunan }}"
                                                                        id="nama">
                                                                    @error('nama')
                                                                        <p class="text-danger text-xs mt-2">
                                                                            {{ $message }}</p>
                                                                    @enderror
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label>Alamat</label>
                                                                    <textarea type="text" rows="7" class="form-control" placeholder="Masukan Alamat" required name="alamat"
                                                                        id="alamat">{{ $perkebunan->alamat }}</textarea>
                                                                    @error('alamat')
                                                                        <p class="text-danger text-xs mt-2">
                                                                            {{ $message }}</p>
                                                                    @enderror
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label>Status</label>
                                                                    <select class="form-select" name="status"
                                                                        id="status" required>
                                                                        <option value="">Pilih Status</option>
                                                                        <option value="Aktif"
                                                                            {{ $perkebunan->status == 'Aktif' ? 'selected' : '' }}>
                                                                            Aktif</option>
                                                                        <option value="NonAktif"
                                                                            {{ $perkebunan->status == 'NonAktif' ? 'selected' : '' }}>
                                                                            NonAktif</option>
                                                                    </select>
                                                                    @error('status')
                                                                        <p class="text-danger text-xs mt-2">
                                                                            {{ $message }}</p>
                                                                    @enderror
                                                                </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Tutup</button>
                                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                                        </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            @elseif (session('jabatan') == 'admin')
                            </div>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead class="text-center">
                                        <tr>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                No</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                Nama Kebun</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Alamat</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($perkebunans as $index => $perkebunan)
                                            <tr>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $index + 1 }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $perkebunan->nama_perkebunan }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $perkebunan->alamat }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $perkebunan->status ?? 'Tidak Ada' }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('auths.footer')
        </div>
    </main>
@endsection
