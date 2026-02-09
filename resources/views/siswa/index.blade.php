@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Form Input -->
    <div class="col-lg-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold text-primary"><i class="bi bi-pencil-square me-2"></i>Tulis Aspirasi</h5>
                <p class="text-muted small mb-0">Sampaikan laporan dengan jelas dan sopan.</p>
            </div>
            <div class="card-body px-4 pb-4">

                <!-- Tampilkan Error Validasi -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('siswa.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Kategori</label>
                        <select name="kategori_id" class="form-select bg-light" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Lokasi Kejadian</label>
                        <input type="text" name="lokasi" class="form-control bg-light" placeholder="Cth: Kelas XI RPL 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Isi Laporan</label>
                        <textarea name="keterangan" class="form-control bg-light" rows="5" placeholder="Jelaskan detail permasalahan..." required></textarea>
                    </div>
<div class="mb-4">
    <label class="form-label fw-semibold small">Foto Bukti (Opsional)</label>

    <!-- Hapus atribut 'required' di bawah ini -->
    <input type="file" name="foto" class="form-control" accept="image/*">

    <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
        *Mendukung JPG, PNG, GIF, dll. Maks 5MB. Boleh dikosongkan.
    </small>
</div>

<button type="submit" class="btn btn-primary w-100 btn-rounded fw-bold py-2 shadow-sm">
    <i class="bi bi-send-fill me-2"></i> KIRIM LAPORAN
</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: History -->
    <div class="col-lg-8">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark"><i class="bi bi-clock-history me-2"></i>Riwayat Laporan</h5>
            </div>
            <div class="card-body px-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="tableSiswa">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th width="30%">Keterangan</th>
                                <th>Status</th>
                                <th>Respon</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayats as $r)
                            <tr>
                                <td>
                                    <span class="d-block fw-bold text-dark">{{ $r->tanggal->format('d M Y') }}</span>
                                    <small class="text-muted">{{ $r->tanggal->format('H:i') }} WIB</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $r->kategori->nama }}</span></td>
                                <td>{{ Str::limit($r->keterangan, 35) }}</td>
                                <td>
                                    @if($r->status == 'Menunggu')
                                        <span class="badge bg-secondary rounded-pill px-3">Pending</span>
                                    @elseif($r->status == 'Proses')
                                        <span class="badge bg-warning text-dark rounded-pill px-3">Proses</span>
                                    @else
                                        <span class="badge bg-success rounded-pill px-3">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- Tombol Chat Selalu Muncul -->
                                    <button class="btn btn-sm btn-info text-white rounded-pill px-3 fw-bold btn-chat shadow-sm"
                                        data-id="{{ $r->id }}">
                                        <i class="bi bi-chat-text-fill me-1"></i> Detail & Balasan
                                        @if($r->feedbacks->count() > 0)
                                            <span class="badge bg-white text-primary ms-1 rounded-circle">{{ $r->feedbacks->count() }}</span>
                                        @endif
                                    </button>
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

<!-- Modal Chat Read-Only (Style WhatsApp) -->
<div class="modal fade" id="chatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="background-color: #f0f2f5;">
            <!-- Header Modal -->
            <div class="modal-header bg-primary text-white border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-white text-primary rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-chat-dots-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold mb-0">Detail Percakapan</h6>
                        <small class="text-white-50" style="font-size: 0.75rem;">Riwayat laporan & tanggapan</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body Chat -->
            <!-- Background pattern opsional -->
            <div class="modal-body p-4" id="siswaChatContainer" style="background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png'); background-size: contain; min-height: 400px;">
                <!-- Chat Bubbles akan di-inject lewat JS -->
            </div>

            <!-- Footer Info -->
            <div class="modal-footer bg-white py-2 justify-content-center">
                <small class="text-muted fst-italic"><i class="bi bi-info-circle me-1"></i> Anda hanya dapat melihat tanggapan.</small>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // 1. Setup DataTable
        $('#tableSiswa').DataTable({
            language: { url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json" },
            order: [[ 0, "desc" ]]
        });

        // 2. Klik Tombol Chat
        $('.btn-chat').click(function() {
            let id = $(this).data('id');
            loadChat(id);
        });

        function loadChat(id) {
            // Tampilkan Loading Spinner
            $('#siswaChatContainer').html(`
                <div class="text-center mt-5">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            `);

            $('#chatModal').modal('show');

            // 3. Ambil Data dari Server
            $.get('/siswa/pengaduan/' + id, function(data) {
                renderChat(data);
            }).fail(function() {
                $('#siswaChatContainer').html('<div class="text-center text-danger mt-5 bg-white p-2 rounded">Gagal memuat data. Silakan coba lagi.</div>');
            });
        }

        // 4. Render Chat (Laporan Siswa + Balasan Admin)
        function renderChat(data) {
            let html = '';
            let feedbacks = data.feedbacks;

            // --- A. BUBBLE KANAN: LAPORAN SISWA ---
            let mainDate = new Date(data.tanggal);
            let mainTime = mainDate.toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'});
            let mainFullDate = mainDate.toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'});

            // Cek Foto
            let fotoHtml = '';
            if(data.foto) {
                fotoHtml = `<div class="mt-2 mb-1">
                                <a href="/storage/${data.foto}" target="_blank">
                                    <img src="/storage/${data.foto}" class="img-fluid rounded border" style="max-height: 200px; width: auto;">
                                </a>
                            </div>`;
            }

            html += `
                <div class="d-flex flex-column align-items-end mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #d1e7dd; border-radius: 15px 15px 0 15px; max-width: 85%;">
                        <div class="card-body p-2 px-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="fw-bold text-success" style="font-size: 0.75rem;">Laporan Anda</small>
                            </div>
                            <p class="mb-1 text-dark" style="font-size: 0.95rem;"><b>Kategori :</b></p>
                            <p class="mb-1 text-dark" style="font-size: 0.95rem;">${data.kategori.nama}</p>
                            <p class="mb-1 text-dark" style="font-size: 0.95rem;"><b>Lokasi :</b></p>
                            <p class="mb-1 text-dark" style="font-size: 0.95rem;">${data.lokasi}</p>
                            <p class="mb-1 text-dark" style="font-size: 0.95rem;"><b>Isi Laporan :</b></p>
                            <p class="mb-1 text-dark" style="font-size: 0.95rem;">${data.keterangan}</p>
                            ${fotoHtml}
                            <div class="text-end">
                                <small class="text-muted" style="font-size: 0.65rem;">
                                    ${mainFullDate} • ${mainTime} <i class="bi bi-check-all text-primary"></i>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Separator -->
                <div class="text-center mb-4">
                    <span class="badge bg-light text-secondary border rounded-pill fw-normal px-3 shadow-sm">Tanggapan Sekolah</span>
                </div>
            `;

            // --- B. BUBBLE KIRI: BALASAN ADMIN ---
            if(feedbacks.length === 0) {
                html += `
                    <div class="text-center mt-3">
                        <div class="d-inline-block bg-white px-3 py-2 rounded-pill shadow-sm text-muted small fst-italic border">
                            Belum ada balasan dari admin.
                        </div>
                    </div>`;
            } else {
                feedbacks.forEach(f => {
                    let dateObj = new Date(f.tanggal);
                    let time = dateObj.toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'});
                    let fullDate = dateObj.toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'});

                    html += `
                        <div class="d-flex flex-column align-items-start mb-3">
                            <div class="card border-0 shadow-sm" style="background-color: #ffffff; border-radius: 0 15px 15px 15px; max-width: 85%;">
                                <div class="card-body p-2 px-3">
                                    <small class="fw-bold text-primary d-block mb-1" style="font-size: 0.75rem;">Admin Sekolah</small>
                                    <p class="mb-1 text-dark" style="font-size: 0.95rem;">${f.isi}</p>
                                    <div class="text-end">
                                        <small class="text-muted" style="font-size: 0.65rem;">
                                            ${fullDate} • ${time}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }

            $('#siswaChatContainer').html(html);

            // Auto scroll ke paling bawah
            let chatBox = document.getElementById('siswaChatContainer');
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    });
</script>
@endsection
