<h2>Pengaduan Telah Diselesaikan</h2>

<p>Halo,</p>

<p>Pengaduan dengan detail berikut telah selesai ditangani oleh teknisi:</p>

<ul>
    <li><strong>Judul:</strong> {{ $laporan->judul }}</li>
    <li><strong>Lokasi:</strong> {{ $laporan->lokasi }}</li>
    <li><strong>Status:</strong> {{ $laporan->status }}</li>
    <li><strong>Tanggal Selesai:</strong> {{ now()->format('d M Y') }}</li>
</ul>

<p>Terima kasih telah menggunakan Sistem Pengaduan Fasilitas Kampus.</p>
