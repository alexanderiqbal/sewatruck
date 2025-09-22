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
                                    <h6>Data Truck</h6>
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
                                                        <h5 class="modal-title" id="myModalLabel">Input Data Truck</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Tutup"></button>
                                                    </div>
                                                    <div class="modal-body scrollable">
                                                        <form role="form" method="POST"
                                                            action="{{ route('owner.simpantruck') }}"
                                                            enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="mb-3">
                                                                <label>No Kendaraan</label>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Masukan Nomor Kendaraan" required
                                                                    name="nomor" id="nomor">
                                                                @error('nomor')
                                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class="mb-3">
                                                                <label>Merk Mobil</label>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Masukan Merk Kendaraan" required
                                                                    name="merk" id="merk">
                                                                @error('merk')
                                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class="mb-3">
                                                                <label>Kapasitas Tangki</label>
                                                                <input type="number" class="form-control"
                                                                    placeholder="Masukan Kapasitas Tangki" required
                                                                    name="tangki" id="tangki">
                                                                @error('tangki')
                                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class="mb-3">
                                                                <label>Status</label>
                                                                <select class="form-select" name="status" id="status"
                                                                    required>
                                                                    <option value="">Pilih Status</option>
                                                                    <option value="Aktif">
                                                                        Aktif</option>
                                                                    <option value="NonAktif">
                                                                        NonAktif</option>

                                                                </select>
                                                                @error('status')
                                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class="mb-3">
                                                                <label>Driver</label>
                                                                <select class="form-select" name="driver" id="driver"
                                                                    required>
                                                                    <option value="">Pilih Driver</option>
                                                                    @foreach ($niks as $nik)
                                                                        <option value="{{ $nik->id_supir }}">
                                                                            {{ $nik->no_nik_supir }} -
                                                                            {{ $nik->nama_supir }}</option>
                                                                    @endforeach

                                                                </select>
                                                                @error('driver')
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
                                                No Kendaraan</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Merk Mobil</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Kapasitas Tangki</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Nama Supir</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Status</th>
                                            <th class="text-secondary opacity-7">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($trucks as $index => $truck)
                                            <tr>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $index + 1 }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $truck->no_kendaraan }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $truck->merk_mobil }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $truck->kapasitas_tangki }}
                                                        Liter</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $truck->nik->nama_supir ?? 'Tidak Ada' }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $truck->status ?? 'Tidak Ada' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="javascript:;"
                                                        class="btn btn-warning font-weight-bold text-xs"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal{{ $truck->id_truck }}">
                                                        Edit
                                                    </a>&nbsp;
                                                    <form action="{{ route('owner.hapustruck', $truck->id_truck) }}"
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
                                            <div class="modal fade" id="editModal{{ $truck->id_truck }}" tabindex="-1"
                                                aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog scrollable">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="myModalLabel">Edit Data
                                                                Truck
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                        </div>
                                                        <div class="modal-body scrollable">
                                                            <form role="form" method="POST"
                                                                action="{{ route('owner.updatetruck', $truck->id_truck) }}"
                                                                enctype="multipart/form-data">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="mb-3">
                                                                    <label>Nomor Kendaraan</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Masukan Nomor Kendaraan" required
                                                                        name="nomor" value="{{ $truck->no_kendaraan }}"
                                                                        id="nomor">
                                                                    @error('nomor')
                                                                        <p class="text-danger text-xs mt-2">
                                                                            {{ $message }}</p>
                                                                    @enderror
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label>Merk Mobil</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Masukan Merk Mobil" required
                                                                        name="merk" value="{{ $truck->merk_mobil }}"
                                                                        id="merk">
                                                                    @error('merk')
                                                                        <p class="text-danger text-xs mt-2">
                                                                            {{ $message }}</p>
                                                                    @enderror
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label>Kapasitas Tangki</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Masukan Kapasitas Tangki" required
                                                                        name="tangki"
                                                                        value="{{ $truck->kapasitas_tangki }}"
                                                                        id="tangki">
                                                                    @error('tangki')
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
                                                                            {{ $truck->status == 'Aktif' ? 'selected' : '' }}>
                                                                            Aktif</option>
                                                                        <option value="NonAktif"
                                                                            {{ $truck->status == 'NonAktif' ? 'selected' : '' }}>
                                                                            NonAktif</option>
                                                                    </select>
                                                                    @error('status')
                                                                        <p class="text-danger text-xs mt-2">
                                                                            {{ $message }}</p>
                                                                    @enderror
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label>Driver</label>
                                                                    <select class="form-select" name="driver"
                                                                        id="driver" required>
                                                                        <option value="">Pilih Driver</option>
                                                                        @foreach ($niks as $nik)
                                                                            <option value="{{ $nik->id_supir }}"
                                                                                {{ $nik->id_supir == $truck->id_supir ? 'selected' : '' }}>
                                                                                {{ $nik->no_nik_supir }} -
                                                                                {{ $nik->nama_supir }}

                                                                            </option>
                                                                        @endforeach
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
                                                No Kendaraan</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Merk Mobil</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Kapasitas Tangki</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                NIK Supir</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($trucks as $index => $truck)
                                            <tr>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $index + 1 }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $truck->no_kendaraan }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $truck->merk_mobil }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $truck->kapasitas_tangki }}
                                                        Liter</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $truck->nik->no_nik_supir ?? 'Tidak Ada' }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span
                                                        class="text-secondary text-xs font-weight-bold">{{ $truck->status ?? 'Tidak Ada' }}</span>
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
