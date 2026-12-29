@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
    <style>
        #table-user {
            width: 100% !important;
        }

        /* Beri ruang di bawah konten agar tidak tertutup floating bar */
        .section {
            transition: padding-bottom 0.35s ease;
        }
        .section.bulk-active {
            padding-bottom: 80px;
        }

        /* Floating Bulk Action Bar - sticky di bawah layar */
        #floating-bulk-bar {
            position: fixed;
            bottom: -100px; /* Awalnya tersembunyi di bawah */
            left: 0;
            right: 0;
            z-index: 9999;
            background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
            border-top: 3px solid #6777ef;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.3);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            transition: bottom 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        #floating-bulk-bar.show {
            bottom: 0;
        }
        #floating-bulk-bar .bulk-info {
            color: #e2e8f0;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        #floating-bulk-bar .bulk-info .badge-count {
            background: #6777ef;
            color: white;
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 15px;
            font-weight: 700;
            min-width: 32px;
            text-align: center;
        }
        #floating-bulk-bar .bulk-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        #floating-bulk-bar .btn {
            font-weight: 600;
            letter-spacing: 0.3px;
            padding: 7px 16px;
            border-radius: 8px;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        #floating-bulk-bar .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        }

        /* Mobile Responsive Adjustments for Management User */
        @media (max-width: 767.98px) {
            .card-header {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 12px;
            }
            .card-header-action {
                width: 100%;
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }
            .card-header-action .btn, .card-header-action .btn-group {
                margin-right: 0 !important;
            }
            .card-header-action .btn-group {
                width: 100%;
            }
            .card-header-action .btn-group label {
                flex: 1;
                text-align: center;
            }
            #floating-bulk-bar {
                padding: 10px 15px;
                justify-content: center;
                text-align: center;
            }
            #floating-bulk-bar .bulk-info {
                width: 100%;
                justify-content: center;
            }
            #floating-bulk-bar .bulk-actions {
                width: 100%;
                justify-content: center;
            }
            #floating-bulk-bar .bulk-actions .btn {
                flex: 1;
                min-width: 90px;
                padding: 6px 8px;
                font-size: 12px;
            }
            .section.bulk-active {
                padding-bottom: 120px;
            }
        }
    </style>
@endpush

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Manajemen User</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Users</div>
            </div>
        </div>

        <div class="section-body">
            {{-- Alert Success --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert"><span>&times;</span></button>
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                </div>
            @endif

            {{-- Alert Error --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert"><span>&times;</span></button>
                        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Daftar Pengguna Sistem</h4>
                    <div class="card-header-action">
                        {{-- Fitur Saklar (Filter Role) --}}
                        <div class="btn-group btn-group-toggle mr-3" data-toggle="buttons">
                            <label class="btn btn-outline-primary active" id="filter-all">
                                <input type="radio" name="options" checked> Semua
                            </label>
                            <label class="btn btn-outline-primary" id="filter-dosen">
                                <input type="radio" name="options"> Dosen
                            </label>
                            <label class="btn btn-outline-primary" id="filter-mahasiswa">
                                <input type="radio" name="options"> Mahasiswa
                            </label>
                        </div>

                        <button class="btn btn-success mr-2" data-toggle="modal" data-target="#modalImportExcel">
                            <i class="fas fa-file-excel"></i> Import Dosen
                        </button>
                        <button class="btn btn-info mr-2" data-toggle="modal" data-target="#modalImportMahasiswa">
                            <i class="fas fa-file-excel"></i> Import Mahasiswa (Excel)
                        </button>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambahUser">
                            <i class="fas fa-plus"></i> Tambah User
                        </button>
                    </div>
                </div>

                {{-- Form Bulk Action - Sekarang tersembunyi, trigger dari floating bar --}}
                <form id="form-bulk-action" action="{{ route('users.bulk-toggle-active') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" id="bulk-action-val" value="">
                </form>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="table-user">
                            <thead>
                                <tr>
                                    <th width="30" class="text-center">
                                        <input type="checkbox" id="check-all-users">
                                    </th>
                                    <th>NUPTKTUPM/NIM</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>Prodi / Tahun</th>
                                    <th>Role</th>
                                    <th class="text-center">Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="text-center">
                                            @if($user->id !== auth()->id())
                                                <input type="checkbox" data-id="{{ $user->id }}" class="user-checkbox">
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td><code class="text-primary font-weight-bold">{{ $user->nidn ?? '-' }}</code></td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if($user->role == 'mahasiswa' || $user->role == 'dosen')
                                                <small class="d-block"><strong>Prodi:</strong> {{ $user->prodi ?? '-' }}</small>
                                            @endif
                                            @if($user->role == 'mahasiswa')
                                                <small class="d-block text-muted"><strong>Tahun:</strong> {{ $user->tahun_masuk ?? '-' }}</small>
                                            @endif
                                            @if($user->role !== 'mahasiswa' && $user->role !== 'dosen')
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if ($user->role == 'lppm')
                                                <div class="badge badge-danger">LPPM</div>
                                            @elseif($user->role == 'dosen')
                                                <div class="badge badge-info">Dosen</div>
                                            @elseif($user->role == 'mahasiswa')
                                                <div class="badge badge-primary">Mahasiswa</div>
                                            @elseif($user->role == 'wadir_ii')
                                                <div class="badge badge-warning">Wadir II</div>
                                            @elseif($user->role == 'kaprodi')
                                                <div class="badge badge-secondary">Kaprodi</div>
                                            @else
                                                <div class="badge badge-success">Administrasi</div>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($user->is_active)
                                                <span class="badge badge-success"><i class="fas fa-check-circle"></i> Aktif</span>
                                            @else
                                                <span class="badge badge-danger"><i class="fas fa-ban"></i> Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap" style="gap: 4px;">
                                                <button type="button" class="btn btn-warning btn-sm btn-edit"
                                                    data-id="{{ $user->id }}"
                                                    data-name="{{ $user->name }}"
                                                    data-email="{{ $user->email }}"
                                                    data-nidn="{{ $user->nidn }}"
                                                    data-no_hp="{{ $user->no_hp }}"
                                                    data-prodi="{{ $user->prodi }}"
                                                    data-tahun_masuk="{{ $user->tahun_masuk }}"
                                                    data-role="{{ $user->role }}">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </button>

                                                {{-- Tombol Nonaktifkan/Aktifkan (khusus mahasiswa & dosen) --}}
                                                @if($user->id !== auth()->id())
                                                <button type="button" class="btn btn-sm {{ $user->is_active ? 'btn-secondary' : 'btn-success' }} btn-toggle-single"
                                                    data-url="{{ route('users.toggle-active', $user->id) }}"
                                                    data-name="{{ $user->name }}"
                                                    data-active="{{ $user->is_active }}"
                                                    title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Kembali' }}">
                                                    <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                                </button>
                                                @endif

                                                <button type="button" class="btn btn-danger btn-sm delete-user-btn-new" data-id="{{ $user->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </section>

    {{-- FLOATING BULK ACTION BAR - Muncul saat user diceklis, selalu terlihat di bawah layar --}}
    <div id="floating-bulk-bar">
        <div class="bulk-info">
            <i class="fas fa-check-square" style="color: #6777ef; font-size: 18px;"></i>
            <span>Terpilih</span>
            <span class="badge-count" id="floating-selected-count">0</span>
            <span>user</span>
        </div>
        <div class="bulk-actions">
            <button type="button" onclick="submitBulk('active')" class="btn btn-success btn-sm">
                <i class="fas fa-user-check mr-1"></i> Aktifkan
            </button>
            <button type="button" onclick="submitBulk('inactive')" class="btn btn-secondary btn-sm">
                <i class="fas fa-user-slash mr-1"></i> Nonaktifkan
            </button>
            <button type="button" onclick="submitBulkDelete()" class="btn btn-danger btn-sm">
                <i class="fas fa-trash mr-1"></i> Hapus Terpilih
            </button>
        </div>
    </div>

    {{-- MODAL TAMBAH USER --}}
    <div class="modal fade" id="modalTambahUser" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <form action="{{ route('users.store') }}" method="POST" class="modal-content neu-card border-0">
                @csrf
                <div class="modal-header bg-primary border-bottom border-dark" style="border-width: 4px !important;">
                    <h5 class="modal-title text-white font-weight-bold">Tambah User Baru</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">NUPTK / NIM <span class="text-danger">*</span></label>
                                <input type="text" name="nidn" class="form-control border-dark" style="border-width: 2px !important;" placeholder="Isi NUPTK/NIM">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control border-dark" style="border-width: 2px !important;" required>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Email</label>
                                <input type="email" name="email" class="form-control border-dark" style="border-width: 2px !important;" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Program Studi (Khusus Mhs/Dosen/Kaprodi) <span class="text-danger">*</span></label>
                                <input list="prodiListDatalist" name="prodi" class="form-control border-dark" style="border-width: 2px !important;" placeholder="Ketik atau pilih Prodi..." required>
                                <datalist id="prodiListDatalist">
                                    @foreach($prodiList as $prodiName)
                                        <option value="{{ $prodiName }}">
                                    @endforeach
                                </datalist>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Tahun Masuk (Khusus Mhs) <span class="text-danger">*</span></label>
                                <input type="text" name="tahun_masuk" class="form-control border-dark" style="border-width: 2px !important;" placeholder="Contoh: 2023" required>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">No. HP <span class="text-danger">*</span></label>
                                <input type="text" name="no_hp" class="form-control border-dark" style="border-width: 2px !important;" required>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Password</label>
                                <input type="password" name="password" class="form-control border-dark" style="border-width: 2px !important;" required>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Role</label>
                                <select name="role" class="form-control border-dark" style="border-width: 2px !important;" required>
                                    <option value="dosen">Dosen</option>
                                    <option value="mahasiswa">Mahasiswa</option>
                                    <option value="lppm">LPPM</option>
                                    <option value="administrasi">Administrasi</option>
                                    <option value="wadir_ii">Wadir II</option>
                                    <option value="kaprodi">Kaprodi</option>
                                    <option value="direktur">Direktur</option>
                                    <option value="ppm">PPM</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top border-dark" style="border-width: 4px !important;">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">BATAL</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">SIMPAN USER</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT USER --}}
    <div class="modal fade" id="modalEditUser" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <form id="formEditUser" method="POST" class="modal-content neu-card border-0">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning border-bottom border-dark" style="border-width: 4px !important;">
                    <h5 class="modal-title text-dark font-weight-bold">Edit Data User</h5>
                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">NUPTK / NIM <span class="text-danger">*</span></label>
                                <input type="text" name="nidn" id="edit_nidn" class="form-control border-dark" style="border-width: 2px !important;">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_name" class="form-control border-dark" style="border-width: 2px !important;" required>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="edit_email" class="form-control border-dark" style="border-width: 2px !important;" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Program Studi (Khusus Mhs/Dosen/Kaprodi) <span class="text-danger">*</span></label>
                                <input list="prodiListDatalistEdit" name="prodi" id="edit_prodi" class="form-control border-dark" style="border-width: 2px !important;" placeholder="Ketik atau pilih Prodi...">
                                <datalist id="prodiListDatalistEdit">
                                    @foreach($prodiList as $prodiName)
                                        <option value="{{ $prodiName }}">
                                    @endforeach
                                </datalist>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Tahun Masuk <span class="text-danger">*</span></label>
                                <input type="text" name="tahun_masuk" id="edit_tahun_masuk" class="form-control border-dark" style="border-width: 2px !important;">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">No. HP <span class="text-danger">*</span></label>
                                <input type="text" name="no_hp" id="edit_no_hp" class="form-control border-dark" style="border-width: 2px !important;">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Role</label>
                                <select name="role" id="edit_role" class="form-control border-dark" style="border-width: 2px !important;" required>
                                    <option value="dosen">Dosen</option>
                                    <option value="mahasiswa">Mahasiswa</option>
                                    <option value="lppm">LPPM</option>
                                    <option value="administrasi">Administrasi</option>
                                    <option value="wadir_ii">Wadir II</option>
                                    <option value="kaprodi">Kaprodi</option>
                                    <option value="direktur">Direktur</option>
                                    <option value="ppm">PPM</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Password <small class="text-muted">(Kosongkan jika tak diganti)</small></label>
                                <input type="password" name="password" class="form-control border-dark" style="border-width: 2px !important;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top border-dark" style="border-width: 4px !important;">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">BATAL</button>
                    <button type="submit" class="btn btn-warning font-weight-bold text-dark">SIMPAN PERUBAHAN</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL IMPORT EXCEL --}}
    <div class="modal fade" id="modalImportExcel" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import Data Dosen dari Excel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pilih File Excel (.xlsx, .xls)</label>
                        <input type="file" name="file" class="form-control" required accept=".xlsx, .xls">
                        <small class="text-muted d-block mt-2">Gunakan format header: <strong>NUPTK | Nama | No HP | Email</strong></small>
                        <a href="{{ asset('template/template_dosen.xlsx') }}" class="btn btn-sm btn-outline-success mt-2">
                            <i class="fas fa-download"></i> Unduh Template Excel
                        </a>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL IMPORT MAHASISWA (EXCEL) --}}
    <div class="modal fade" id="modalImportMahasiswa" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="{{ route('users.import-mahasiswa') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import Data Mahasiswa (Dari Excel)</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pilih File Excel (.xlsx, .xls)</label>
                        <input type="file" name="file_excel" class="form-control" required accept=".xlsx, .xls">
                        <small class="text-muted d-block mt-2">Gunakan format header Excel: <strong>NIM | Nama | Email | No HP | Prodi | Tahun Masuk</strong></small>
                        <a href="{{ asset('template/template_mahasiswa.xlsx') }}" class="btn btn-sm btn-outline-success mt-2">
                            <i class="fas fa-download"></i> Unduh Template Excel
                        </a>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
    <script>
    $(document).ready(function() {
        // Inisialisasi DataTable
        var table = $("#table-user").DataTable({
            "language": {
                "emptyTable": "Belum ada data user."
            },
            "columnDefs": [
                { "orderable": false, "targets": [0, 7] } // Disable ordering on checkboxes and action column
            ]
        });

        // Logika Filter Saklar dengan Regex (Exact Match)
        $('#filter-all').on('click', function() {
            table.column(5).search('').draw();
        });

        $('#filter-dosen').on('click', function() {
            table.column(5).search('^Dosen$', true, false).draw();
        });

        $('#filter-mahasiswa').on('click', function() {
            table.column(5).search('^Mahasiswa$', true, false).draw();
        });

        // Logika Edit Modal (Gunakan Event Delegation agar jalan di DataTable)
        $(document).on('click', '.btn-edit', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const email = $(this).data('email');
            const nidn = $(this).data('nidn');
            const no_hp = $(this).data('no_hp');
            const prodi = $(this).data('prodi');
            const tahun_masuk = $(this).data('tahun_masuk');
            const role = $(this).data('role');

            $('#edit_name').val(name);
            $('#edit_email').val(email);
            $('#edit_nidn').val(nidn);
            $('#edit_no_hp').val(no_hp);
            $('#edit_prodi').val(prodi);
            $('#edit_tahun_masuk').val(tahun_masuk);
            $('#edit_role').val(role);

            $('#formEditUser').attr('action', '/users/' + id);
            $('#modalEditUser').modal('show');
        });

        // Check All Checkboxes (semua halaman hasil filter)
        $('#check-all-users').on('click', function() {
            var isChecked = this.checked;
            // Iterasi semua baris yang ter-filter (termasuk halaman lain)
            table.rows({ 'search': 'applied' }).every(function() {
                var node = this.node();
                $(node).find('input.user-checkbox').prop('checked', isChecked);
            });
            updateBulkPanel();
        });

        // Individual Checkbox Click
        $(document).on('click', '.user-checkbox', function() {
            var allFiltered = table.rows({ 'search': 'applied' }).count();
            var checkedFiltered = 0;
            table.rows({ 'search': 'applied' }).every(function() {
                if ($(this.node()).find('input.user-checkbox').is(':checked')) checkedFiltered++;
            });
            if (checkedFiltered === 0) {
                $('#check-all-users').prop('checked', false).prop('indeterminate', false);
            } else if (checkedFiltered === allFiltered) {
                $('#check-all-users').prop('checked', true).prop('indeterminate', false);
            } else {
                $('#check-all-users').prop('checked', false).prop('indeterminate', true);
            }
            updateBulkPanel();
        });

        function updateBulkPanel() {
            var checkedCount = 0;
            table.rows({ 'search': 'applied' }).every(function() {
                if ($(this.node()).find('input.user-checkbox').is(':checked')) checkedCount++;
            });

            if (checkedCount > 0) {
                $('#floating-selected-count').text(checkedCount);
                $('#floating-bulk-bar').addClass('show');
                $('section.section').addClass('bulk-active');
            } else {
                $('#floating-bulk-bar').removeClass('show');
                $('section.section').removeClass('bulk-active');
            }
        }

        // Handle single toggle active click
        $(document).on('click', '.btn-toggle-single', function() {
            var url = $(this).data('url');
            var name = $(this).data('name');
            var isActive = $(this).data('active');
            var actionText = isActive ? 'menonaktifkan' : 'mengaktifkan kembali';

            Swal.fire({
                title: 'KONFIRMASI',
                text: 'Apakah Anda yakin ingin ' + actionText + ' akun ' + name + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'YA, LANJUTKAN',
                cancelButtonText: 'BATAL',
                customClass: {
                    popup: 'swal2-neubrutalism'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = $('<form>', {
                        'action': url,
                        'method': 'POST'
                    }).append($('<input>', {
                        'type': 'hidden',
                        'name': '_token',
                        'value': '{{ csrf_token() }}'
                    }));
                    $('body').append(form);
                    form.submit();
                }
            });
        });

        // Handle delete single click
        $(document).on('click', '.delete-user-btn-new', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'HAPUS USER?',
                text: 'Apakah Anda yakin ingin menghapus user ini secara permanen?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'YA, HAPUS',
                cancelButtonText: 'BATAL',
                customClass: {
                    popup: 'swal2-neubrutalism'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = $('<form>', {
                        'action': '/users/' + id,
                        'method': 'POST'
                    }).append($('<input>', {
                        'type': 'hidden',
                        'name': '_token',
                        'value': '{{ csrf_token() }}'
                    })).append($('<input>', {
                        'type': 'hidden',
                        'name': '_method',
                        'value': 'DELETE'
                    }));
                    $('body').append(form);
                    form.submit();
                }
            });
        });
    });

    function submitBulk(actionType) {
        var actionText = actionType === 'active' ? 'mengaktifkan' : 'menonaktifkan';

        Swal.fire({
            title: 'TINDAKAN MASSAL',
            text: 'Apakah Anda yakin ingin ' + actionText + ' semua user terpilih secara massal?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'YA, PROSES',
            cancelButtonText: 'BATAL',
            customClass: {
                popup: 'swal2-neubrutalism'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $('#bulk-action-val').val(actionType);

                // Hapus hidden inputs lama agar tidak duplikat
                $('#form-bulk-action input[name="user_ids[]"]').remove();

                // Kumpulkan semua ID yang di-check dari SEMUA halaman DataTable
                var table = $('#table-user').DataTable();
                table.rows({ 'search': 'applied' }).every(function() {
                    var checkbox = $(this.node()).find('input.user-checkbox');
                    if (checkbox.is(':checked')) {
                        var uid = checkbox.data('id');
                        $('<input>').attr({
                            type: 'hidden',
                            name: 'user_ids[]',
                            value: uid
                        }).appendTo('#form-bulk-action');
                    }
                });

                $('#form-bulk-action').submit();
            }
        });
    }

    function submitBulkDelete() {
        Swal.fire({
            title: 'HAPUS MASSAL?',
            html: '<p class="text-danger font-weight-bold">Tindakan ini <u>TIDAK DAPAT DIBATALKAN</u>!</p><p>Semua user yang dipilih akan dihapus secara permanen dari sistem.</p>',
            icon: 'error',
            showCancelButton: true,
            confirmButtonText: 'YA, HAPUS SEMUA',
            confirmButtonColor: '#dc3545',
            cancelButtonText: 'BATAL',
            customClass: {
                popup: 'swal2-neubrutalism'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Kumpulkan semua ID yang di-check
                var table = $('#table-user').DataTable();
                var ids = [];
                table.rows({ 'search': 'applied' }).every(function() {
                    var checkbox = $(this.node()).find('input.user-checkbox');
                    if (checkbox.is(':checked')) {
                        ids.push(checkbox.data('id'));
                    }
                });

                if (ids.length === 0) return;

                // Buat form baru khusus untuk bulk delete
                var form = $('<form>', {
                    'action': '{{ route("users.bulk-delete") }}',
                    'method': 'POST'
                }).append($('<input>', {
                    'type': 'hidden',
                    'name': '_token',
                    'value': '{{ csrf_token() }}'
                }));

                $.each(ids, function(i, uid) {
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'user_ids[]',
                        'value': uid
                    }));
                });

                $('body').append(form);
                form.submit();
            }
        });
    }
</script>
@endpush
