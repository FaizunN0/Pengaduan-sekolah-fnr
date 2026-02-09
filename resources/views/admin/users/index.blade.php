@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-primary mb-0">
                    <i class="bi bi-people-fill me-2"></i>Manajemen User
                </h5>
                <button class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm" onclick="createMode()">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah User
                </button>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="tableUser">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Kelas</th> <!-- Kolom Kelas dipisah -->
                                <th>NIS (Siswa)</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $index => $u)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>
                                    @if($u->is_admin)
                                        <span class="badge bg-primary">Admin</span>
                                    @else
                                        <span class="badge bg-secondary">Siswa</span>
                                    @endif
                                </td>
                                <td>{{ $u->kelas ?? '-' }}</td> <!-- Tampilkan Kelas untuk semua -->
                                <td>
                                    @if(!$u->is_admin)
                                        {{ $u->nis }}
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm text-white rounded-circle shadow-sm me-1"
                                        onclick='editMode(@json($u))' title="Edit / Reset Password">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm rounded-circle shadow-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL FORM -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="modalLabel">Form User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formUser" method="POST">
                    @csrf
                    <div id="methodContainer"></div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Role</label>
                            <select name="role" id="role" class="form-select" onchange="toggleFields()">
                                <option value="siswa">Siswa</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <!-- Input KELAS (Sekarang Wajib untuk Admin & Siswa) -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Kelas / Jabatan</label>
                            <input type="text" name="kelas" id="kelas" class="form-control" placeholder="Contoh: XII RPL 1" required>
                        </div>
                    </div>

                    <!-- Input NIS (Hanya Muncul Jika Role = Siswa) -->
                    <div class="mb-3" id="nisContainer">
                        <label class="form-label small fw-bold">NIS (Nomor Induk Siswa)</label>
                        <input type="number" name="nis" id="nis" class="form-control" placeholder="Hanya untuk siswa">
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label small fw-bold" id="passLabel">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter">
                        <small class="text-primary d-none fst-italic" id="passHelp">
                            <i class="bi bi-info-circle"></i> Biarkan kosong jika tidak ingin ganti password.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Data</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#tableUser').DataTable();
    });

    // Fungsi Logika Tampilan Field
    function toggleFields() {
        let role = $('#role').val();

        if(role === 'admin') {
            // Jika Admin: Sembunyikan NIS, Kosongkan NIS
            $('#nisContainer').slideUp();
            $('#nis').val('');
            $('#nis').removeAttr('required'); // Hapus required biar gak error validasi HTML
        } else {
            // Jika Siswa: Tampilkan NIS
            $('#nisContainer').slideDown();
            // Optional: Tambah required lewat JS jika mode create
        }
    }

    function createMode() {
        $('#modalLabel').text('Tambah User Baru');
        $('#formUser').attr('action', "{{ route('users.store') }}");
        $('#methodContainer').html('');
        $('#formUser')[0].reset();

        // Reset Password UI
        $('#passLabel').text('Password (Wajib)');
        $('#password').attr('required', true);
        $('#passHelp').addClass('d-none');

        toggleFields();
        $('#userModal').modal('show');
    }

    function editMode(user) {
        $('#modalLabel').text('Edit User');
        $('#formUser').attr('action', '/admin/users/' + user.id);
        $('#methodContainer').html('@method("PUT")');

        // Isi Data
        $('#name').val(user.name);
        $('#email').val(user.email);
        $('#role').val(user.is_admin ? 'admin' : 'siswa');
        $('#kelas').val(user.kelas); // Kelas selalu diisi
        $('#nis').val(user.nis);

        // Reset Password UI
        $('#passLabel').text('Password Baru (Opsional)');
        $('#password').removeAttr('required');
        $('#password').val('');
        $('#passHelp').removeClass('d-none');

        toggleFields();
        $('#userModal').modal('show');
    }
</script>
@endsection
