
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Pesanan - Smart Cafe</title>
    <link rel="stylesheet" href="{{ asset('css/kasir.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        .queue-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
            padding: 18px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .queue-select {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #3B2418;
            font-weight: 600;
        }
        .queue-select input,
        .queue-checkbox {
            width: 18px;
            height: 18px;
            accent-color: #70452B;
            cursor: pointer;
        }
        .queue-action {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn-update-all {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            background: #70452B;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-update-all:hover {
            background: #54321f;
        }
        .btn-update-all:disabled {
            background: #b9aaa0;
            cursor: not-allowed;
        }
        .queue-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }
        .queue-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #eee5de;
        }
        .queue-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }
        .queue-card-header h3 {
            margin: 0;
            color: #3B2418;
            font-size: 17px;
        }
        .queue-card-header label {
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }
        .queue-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #e8f0fa;
            color: #356da5;
            font-size: 12px;
            font-weight: 600;
        }
        .queue-timeline {
            display: flex;
            align-items: center;
            margin: 22px 0;
        }
        .queue-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            text-align: center;
            gap: 7px;
        }
        .queue-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #70452B;
            color: white;
            font-size: 12px;
        }
        .queue-step.inactive .queue-circle {
            background: #e5ddd7;
            color: #8b7c72;
        }
        .queue-step span {
            font-size: 11px;
            color: #70452B;
            font-weight: 600;
        }
        .queue-line {
            height: 3px;
            flex: 0.5;
            background: #70452B;
            margin-bottom: 20px;
        }
        .queue-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 18px;
            padding-top: 15px;
            border-top: 1px solid #eee5de;
        }
        .queue-info div {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .queue-info span {
            font-size: 12px;
            color: #88776c;
        }
        .queue-info strong {
            color: #3B2418;
            font-size: 14px;
        }
        .queue-description {
            color: #806d60;
            font-size: 13px;
            margin-top: 12px;
        }

        /* RINCIAN MENU PESANAN */
        .queue-menu-details {
            margin-top: 16px;
            padding: 14px;
            background: #faf7f4;
            border: 1px solid #eee5de;
            border-radius: 9px;
        }
        .queue-menu-details h4 {
            margin: 0 0 12px;
            color: #3B2418;
            font-size: 14px;
        }
        .queue-menu-details h4 i {
            margin-right: 6px;
            color: #a87955;
        }
        .queue-menu-item {
            display: flex;
            justify-content: space-between;
            padding: 7px 0;
            border-bottom: 1px solid #eee5de;
            color: #51443d;
            font-size: 13px;
        }
        .queue-menu-item:last-child {
            border-bottom: none;
        }
        .queue-menu-item strong {
            color: #70452B;
            font-weight: 600;
        }
        .queue-no-menu {
            margin: 0;
            color: #88776c;
            font-size: 12px;
        }

        .queue-empty {
            background: white;
            padding: 45px 20px;
            text-align: center;
            border-radius: 12px;
        }
        .queue-empty i {
            font-size: 42px;
            color: #a87955;
            margin-bottom: 15px;
        }
        .queue-empty h3 {
            color: #3B2418;
        }
        .queue-empty p {
            color: #88776c;
        }
        .alert-error {
            padding: 12px 16px;
            margin-bottom: 18px;
            border-radius: 8px;
            background: #fde8e8;
            color: #a52b2b;
        }
        @media (max-width: 600px) {
            .queue-toolbar {
                align-items: flex-start;
            }
            .queue-action {
                width: 100%;
            }
            .btn-update-all {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="kasir-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">
                <i class="fa-solid fa-mug-hot"></i>
            </div>
            <div class="logo-text">
                <div class="logo-title">SMART CAFE</div>
                <div class="logo-subtitle">Smart Ordering Cafe</div>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="/kasir/dashboard">
                    <span class="menu-icon"><i class="fa-solid fa-house"></i></span>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="/kasir/pesanan-masuk">
                    <span class="menu-icon"><i class="fa-solid fa-receipt"></i></span>
                    <span class="menu-text">Pesanan Masuk</span>
                </a>
            </li>
            <li>
                <a href="/kasir/proses" class="active">
                    <span class="menu-icon"><i class="fa-solid fa-clock"></i></span>
                    <span class="menu-text">Proses</span>
                </a>
            </li>
            <li>
                <a href="/kasir/transaksi">
                    <span class="menu-icon"><i class="fa-solid fa-chart-column"></i></span>
                    <span class="menu-text">Transaksi</span>
                </a>
            </li>
            <li>
                <a href="/kasir/riwayat">
                    <span class="menu-icon"><i class="fa-solid fa-clock-rotate-left"></i></span>
                    <span class="menu-text">Riwayat</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-bottom">
            <div class="sidebar-coffee">
                <i class="fa-solid fa-mug-hot"></i>
            </div>
            <div>Good Food</div>
            <div>Better Mood</div>
            <div class="sidebar-bottom-line"></div>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">
        <div class="top-bar">
            <div class="staff">
                <div class="staff-icon">
                    <i class="fa-solid fa-user"></i>
                </div>
                <span>Kasir</span>
                <a href="/kasir/logout" style="margin-left: 15px; color: #df4040; text-decoration: none; font-weight: 600;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <div class="page-title">
                <h1>Proses Pesanan</h1>
                <p>Pantau antrean dan perbarui beberapa pesanan sekaligus.</p>
                <div class="title-line"></div>
            </div>

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            @if ($pesanan->count() > 0)

                <!-- FORM PERBARUI SEMUA -->
                <form id="formUpdateSekaligus" action="{{ route('kasir.updateSemua') }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="Selesai">

                    <!-- TOOLBAR -->
                    <div class="queue-toolbar">
                        <label class="queue-select">
                            <input type="checkbox" id="pilihSemua">
                            Pilih Semua
                        </label>
                        <div class="queue-action">
                            <span id="jumlahDipilih" style="color:#806d60;font-size:13px;">0 pesanan dipilih</span>
                            <button type="submit" class="btn-update-all" id="btnUpdateAll" disabled>
                                <i class="fa-solid fa-check-double"></i> Perbarui Semua
                            </button>
                        </div>
                    </div>

                    <!-- DAFTAR PESANAN -->
                    <div class="queue-list">
                        @foreach ($pesanan as $item)
                            <div class="queue-card">
                                <div class="queue-card-header">
                                    <h3>{{ $item->nomor_pesanan }}</h3>
                                    <label>
                                        <input type="checkbox" class="queue-checkbox" name="pesanan_ids[]" value="{{ $item->pesanan_id }}">
                                        <span style="font-size:12px;color:#70452B;">Pilih</span>
                                    </label>
                                </div>

                                <span class="queue-status">
                                    <i class="fa-solid fa-mug-hot"></i> Diproses
                                </span>

                                <!-- TIMELINE -->
                                <div class="queue-timeline">
                                    <div class="queue-step inactive">
                                        <div class="queue-circle"><i class="fa-solid fa-clock"></i></div>
                                        <span>Menunggu</span>
                                    </div>
                                    <div class="queue-line"></div>
                                    <div class="queue-step">
                                        <div class="queue-circle"><i class="fa-solid fa-check"></i></div>
                                        <span>Diproses</span>
                                    </div>
                                    <div class="queue-line" style="background:#e5ddd7;"></div>
                                    <div class="queue-step inactive">
                                        <div class="queue-circle"><i class="fa-solid fa-check"></i></div>
                                        <span>Selesai</span>
                                    </div>
                                </div>

                                <div class="queue-description">
                                    <i class="fa-solid fa-circle-info"></i>
                                    Pesanan sedang dibuat. Kasir dapat menyelesaikan pesanan setelah minuman siap.
                                </div>

                                <!-- RINCIAN MENU PESANAN -->
                                <div class="queue-menu-details">
                                    <h4><i class="fa-solid fa-utensils"></i> Rincian Pesanan</h4>
                                    @forelse ($item->detailPesanan as $detail)
                                        <div class="queue-menu-item">
                                            <span>{{ $detail->menu->nama_menu ?? '-' }}</span>
                                            <strong>{{ $detail->jumlah }} ×</strong>
                                        </div>
                                    @empty
                                        <p class="queue-no-menu">Belum ada rincian menu.</p>
                                    @endforelse
                                </div>

                                <!-- INFORMASI PESANAN -->
                                <div class="queue-info">
                                    <div>
                                        <span>Nama Pelanggan</span>
                                        <strong>{{ $item->pelanggan->nama ?? '-' }}</strong>
                                    </div>
                                    <div>
                                        <span>Meja</span>
                                        <strong>{{ $item->pelanggan->nomor_meja ?? '-' }}</strong>
                                    </div>
                                    <div>
                                        <span>Total Pesanan</span>
                                        <strong>Rp{{ number_format($item->total, 0, ',', '.') }}</strong>
                                    </div>
                                    <div>
                                        <span>Status</span>
                                        <strong>Diproses</strong>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </form>
            @else
                <div class="queue-empty">
                    <i class="fa-solid fa-mug-hot"></i>
                    <h3>Tidak ada pesanan yang sedang diproses</h3>
                    <p>Pesanan yang sudah diterima akan muncul di halaman ini.</p>
                </div>
            @endif
        </div>
    </main>
</div>

<!-- JAVASCRIPT -->
<script src="{{ asset('js/kasir.js') }}"></script>
<script>
    const pilihSemua = document.getElementById('pilihSemua');
    const checkboxPesanan = document.querySelectorAll('.queue-checkbox');
    const jumlahDipilih = document.getElementById('jumlahDipilih');
    const btnUpdateAll = document.getElementById('btnUpdateAll');
    const formUpdateSekaligus = document.getElementById('formUpdateSekaligus');

    // Memperbarui jumlah pesanan yang dipilih
    function perbaruiPilihan() {
        const jumlah = document.querySelectorAll('.queue-checkbox:checked').length;

        if (jumlahDipilih) {
            jumlahDipilih.textContent = jumlah + ' pesanan dipilih';
        }
        if (btnUpdateAll) {
            btnUpdateAll.disabled = jumlah === 0;
        }
        if (pilihSemua) {
            pilihSemua.checked = checkboxPesanan.length > 0 && jumlah === checkboxPesanan.length;
            pilihSemua.indeterminate = jumlah > 0 && jumlah < checkboxPesanan.length;
        }
    }

    // Pilih semua pesanan
    if (pilihSemua) {
        pilihSemua.addEventListener('change', function() {
            checkboxPesanan.forEach(function(checkbox) {
                checkbox.checked = pilihSemua.checked;
            });
            perbaruiPilihan();
        });
    }

    // Pilih pesanan satu per satu
    checkboxPesanan.forEach(function(checkbox) {
        checkbox.addEventListener('change', perbaruiPilihan);
    });

    // Konfirmasi sebelum memperbarui
    let sedangMengirimForm = false;

    if (formUpdateSekaligus) {
        formUpdateSekaligus.addEventListener('submit', function(event) {
            const jumlah = document.querySelectorAll('.queue-checkbox:checked').length;

            if (jumlah === 0) {
                event.preventDefault();
                alert('Pilih minimal satu pesanan terlebih dahulu.');
                return;
            }

            const yakin = confirm('Apakah kamu yakin ingin menyelesaikan ' + jumlah + ' pesanan yang dipilih?');

            if (!yakin) {
                event.preventDefault();
                return;
            }

            sedangMengirimForm = true;
        });
    }

    perbaruiPilihan();

    // Pembaruan otomatis setiap 10 detik
    setInterval(function() {
        if (document.hidden || sedangMengirimForm) {
            return;
        }

        // Jangan menghapus pilihan ketika kasir sedang memilih
        const adaPilihan = document.querySelectorAll('.queue-checkbox:checked').length > 0;

        if (adaPilihan) {
            return;
        }

        window.location.reload();
    }, 10000);
</script>
</body>
</html>
