@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="fw-bold text-primary mb-0"><i class="bi bi-inbox-fill me-2"></i>Aspirasi Masuk</h5>
            <small class="text-muted">Kelola laporan dan berikan tanggapan kepada siswa.</small>
        </div>
        <button class="btn btn-success btn-sm btn-rounded shadow-sm px-3" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tableAdmin">
                <thead class="table-light">
                    <tr>
                        <th>Tgl</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengaduans as $p)
                    <tr>
                        <td>{{ $p->tanggal->format('d/m/y') }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $p->user->name }}</div>
                            <small class="text-muted">{{ $p->user->kelas }}</small>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $p->kategori->nama }}</span></td>
                        <td>{{ $p->lokasi }}</td>
                        <td>
                             @if($p->status == 'Menunggu') <span class="badge bg-secondary">Menunggu</span>
                             @elseif($p->status == 'Proses') <span class="badge bg-warning text-dark">Proses</span>
                             @else <span class="badge bg-success">Selesai</span> @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-primary btn-sm btn-rounded px-3 btn-aksi shadow-sm" data-id="{{ $p->id }}">
                                <i class="bi bi-eye-fill me-1"></i> Detail
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail & Multi Chat -->
<div class="modal fade" id="actionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="overflow: hidden;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-chat-square-text-fill me-2"></i>Tindak Lanjut</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0" style="min-height: 550px;">

                    <!-- KIRI: Detail Laporan -->
                    <div class="col-lg-5 p-4 border-end bg-white d-flex flex-column">
                        <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">Detail Laporan</h6>
                        <table class="table table-sm table-borderless small mb-3">
                            <tr><td class="text-muted" width="80">Pelapor</td><td class="fw-bold" id="d_nama"></td></tr>
                            <tr><td class="text-muted">Kelas</td><td id="d_kelas"></td></tr>
                            <tr><td class="text-muted">Lokasi</td><td id="d_lokasi"></td></tr>
                            <tr><td class="text-muted">Tanggal</td><td id="d_tgl"></td></tr>
                        </table>

                        <div class="bg-light p-3 rounded mb-3 border flex-grow-1">
                            <small class="text-muted d-block mb-1 fw-bold">Isi Aduan:</small>
                            <p class="mb-0 text-dark small" id="d_ket" style="white-space: pre-wrap;"></p>
                        </div>

                        <div class="mb-3 text-center">
                            <button type="button" class="btn btn-outline-primary btn-sm w-100" onclick="$('#imgContainer').slideToggle()">
                                <i class="bi bi-image me-1"></i> Lihat/Sembunyikan Foto
                            </button>
                            <div id="imgContainer" class="mt-2" style="display:none;">
                                <img id="d_foto" src="" class="img-fluid rounded border shadow-sm">
                            </div>
                        </div>

                        <div class="card bg-light border p-3 mt-auto">
                            <form id="formStatus" method="POST">
                                @csrf @method('PUT')
                                <label class="small fw-bold mb-1 text-primary">Update Status Penyelesaian:</label>
                                <div class="input-group">
                                    <select name="status" id="selectStatus" class="form-select form-select-sm">
                                        <option value="Menunggu">Menunggu</option>
                                        <option value="Proses">Proses</option>
                                        <option value="Selesai">Selesai</option>
                                    </select>
                                    <button class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i> Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- KANAN: Chat History -->
                    <div class="col-lg-7 d-flex flex-column bg-light">
                        <div class="p-3 border-bottom bg-white shadow-sm d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-chat-dots-fill me-2"></i>Riwayat Feedback</h6>
                            <span class="badge bg-success rounded-pill" id="chatCount">0 Balasan</span>
                        </div>

                        <!-- Area Chat Scrollable -->
                        <div class="flex-grow-1 p-3" id="chatContainer" style="overflow-y: auto; max-height: 400px; background-color: #eef2f7;">
                            <!-- Chat items will be injected here -->
                        </div>

                        <!-- Form Input Chat -->
                        <div class="p-3 bg-white border-top">
                            <form id="formFeedbackAjax">
                                @csrf
                                <input type="hidden" name="pengaduan_id" id="feedback_id">
                                <div class="input-group">
                                    <input type="text" name="isi" class="form-control" placeholder="Tulis balasan untuk siswa..." required autocomplete="off">
                                    <button class="btn btn-success"><i class="bi bi-send-fill me-1"></i> Kirim</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#tableAdmin').DataTable({
            language: { url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json" }
        });

        // 1. Load Data ke Modal
        $('.btn-aksi').click(function() {
            let id = $(this).data('id');
            // Reset UI
            $('#chatContainer').html('<div class="text-center mt-5"><div class="spinner-border text-primary"></div></div>');
            $('#imgContainer').hide();

            loadPengaduan(id);
        });

        function loadPengaduan(id) {
            $.get('/admin/pengaduan/' + id, function(data) {
                // Info Dasar
                $('#d_nama').text(data.user.name);
                $('#d_kelas').text(data.user.kelas);
                $('#d_lokasi').text(data.lokasi);
                $('#d_tgl').text(new Date(data.tanggal).toLocaleDateString('id-ID'));
                $('#d_ket').text(data.keterangan);
                $('#d_foto').attr('src', '/storage/' + data.foto);

                $('#selectStatus').val(data.status);
                $('#formStatus').attr('action', '/admin/pengaduan/' + id);
                $('#feedback_id').val(id);

                // Render Chat
                renderChat(data.feedbacks);

                $('#actionModal').modal('show');
            }).fail(function() {
                Swal.fire('Error', 'Gagal memuat data', 'error');
            });
        }

        function renderChat(feedbacks) {
            let html = '';
            $('#chatCount').text(feedbacks.length + ' Pesan');

            if(feedbacks.length === 0) {
                html = `
                    <div class="text-center text-muted mt-5 opacity-50">
                        <i class="bi bi-chat-square-text fs-1"></i>
                        <p class="mt-2 small">Belum ada tanggapan.</p>
                    </div>`;
            } else {
                feedbacks.forEach(f => {
                    let date = new Date(f.tanggal).toLocaleString('id-ID', {day:'numeric', month:'short', hour:'2-digit', minute:'2-digit'});
                    html += `
                        <div class="d-flex justify-content-end mb-3">
                            <div class="d-flex flex-column align-items-end" style="max-width: 80%;">
                                <div class="card border-0 shadow-sm" style="background-color: #d1e7dd; border-radius: 15px 15px 0 15px;">
                                    <div class="card-body py-2 px-3">
                                        <p class="mb-0 text-dark small">${f.isi}</p>
                                    </div>
                                </div>
                                <small class="text-muted mt-1" style="font-size: 0.65rem;">Admin • ${date}</small>
                            </div>
                        </div>
                    `;
                });
            }

            $('#chatContainer').html(html);
            // Auto Scroll Bottom
            let chatBox = document.getElementById('chatContainer');
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // 2. Kirim Feedback via AJAX
        $('#formFeedbackAjax').submit(function(e) {
            e.preventDefault();
            let formData = $(this).serialize();
            let id = $('#feedback_id').val();
            let input = $('input[name="isi"]');

            if(input.val().trim() === "") return;

            $.post("{{ route('admin.feedback.store') }}", formData, function(response) {
                input.val('');
                loadPengaduan(id); // Reload chat
            }).fail(function() {
                Swal.fire('Gagal', 'Terjadi kesalahan jaringan', 'error');
            });
        });
    });
</script>
@endsection
