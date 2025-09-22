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
                                    <h6>Data Kartu Timbangan Kebun</h6>
                                </div>
                                @if (session('jabatan') === 'admin')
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
                                                        <h5 class="modal-title" id="myModalLabel">Input Data Kartu Timbangan
                                                            Kebun</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Tutup"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form role="form" method="POST"
                                                            action="{{ route('admin.simpanktk') }}"
                                                            enctype="multipart/form-data">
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
                                                                <textarea required rows="7" class="form-control" placeholder="Masukan Alamat" name="alamat" id="alamat"></textarea>
                                                                @error('alamat')
                                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class="mb-3">
                                                                <label>Status</label>
                                                                <select class="form-select" name="status" id="status"
                                                                    required>
                                                                    <option value="">Pilih Status</option>
                                                                    @foreach ($statusList as $status)
                                                                        <option value="{{ $status->id_status }}">
                                                                            {{ $status->jenis_status }}</option>
                                                                    @endforeach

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
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead class="text-center">

                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            No</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            No Tiket Kebun</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Tanggal</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Nama Kebun</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Nama PKS</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Nomor Kendaraan</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Tarra</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Bruto</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Netto</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Status</th>
                                        <th class="text-secondary opacity-7">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="text-center">
                                                <a href="javascript:;" class="text-warning font-weight-bold text-xs"
                                                    data-toggle="tooltip" data-original-title="Edit user">
                                                    Edit
                                                </a>&nbsp;
                                                <a href="javascript:;" class="text-danger font-weight-bold text-xs"
                                                    data-toggle="tooltip" data-original-title="Edit user">
                                                    Delete
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            @elseif (session('jabatan') === 'owner')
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
                                                    <h5 class="modal-title" id="myModalLabel">Input Data Kartu Timbangan
                                                        Kebun</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Tutup"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form role="form" method="POST"
                                                        action="{{ route('admin.simpanktk') }}"
                                                        enctype="multipart/form-data">
                                                        <div class="mb-3">
                                                            <label>Tanggal</label>
                                                            <input type="date" class="form-control" required
                                                                name="nama" id="nama">
                                                            @error('nama')
                                                                <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Nomor Tiket Kebun</label>
                                                            <input type="text" class="form-control" required
                                                                name="nama" id="nama">
                                                            @error('nama')
                                                                <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Nama Kebun</label>
                                                            <select class="form-select" name="status" id="status"
                                                                required>
                                                                <option value="">Pilih Kebun</option>
                                                                @foreach ($kebuns as $kebun)
                                                                    <option value="{{ $kebun->id_perkebunan }}">
                                                                        {{ $kebun->nama_perkebunan }}</option>
                                                                @endforeach

                                                            </select>
                                                            @error('status')
                                                                <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Nama Pabrik</label>
                                                            <select class="form-select" name="status" id="status"
                                                                required>
                                                                <option value="">Pilih Kebun</option>
                                                                @foreach ($kebuns as $kebun)
                                                                    <option value="{{ $kebun->id_perkebunan }}">
                                                                        {{ $kebun->nama_perkebunan }}</option>
                                                                @endforeach

                                                            </select>
                                                            @error('status')
                                                                <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>No Kendaraan</label>
                                                            <select class="form-select" name="status" id="status"
                                                                required>
                                                                <option value="">Pilih Kebun</option>
                                                                @foreach ($kebuns as $kebun)
                                                                    <option value="{{ $kebun->id_perkebunan }}">
                                                                        {{ $kebun->nama_perkebunan }}</option>
                                                                @endforeach

                                                            </select>
                                                            @error('status')
                                                                <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Tarra</label>
                                                            <input type="text" class="form-control" required>
                                                            @error('status')
                                                                <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Bruto</label>
                                                            <input type="text" class="form-control" required>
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
                                                No Tiket Kebun</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Tanggal</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Nama Kebun</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Nama PKS</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Nomor Kendaraan</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Tarra</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Bruto</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Netto (Hasil Pengurangan Bruto - Tarra)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                                            </td>
                                        </tr>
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
