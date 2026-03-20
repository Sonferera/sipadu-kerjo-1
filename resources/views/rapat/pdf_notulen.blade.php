<!DOCTYPE html>
<html>
<head>
    <title>Notulen Rapat</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12pt; }
        .header { text-align: center; border-bottom: 3px double black; padding-bottom: 10px; margin-bottom: 20px; }
        .judul { text-align: center; text-transform: uppercase; margin-bottom: 20px; }
        .meta-table { width: 100%; margin-bottom: 20px; }
        .meta-table td { vertical-align: top; padding: 2px; }
        .content { text-align: justify; line-height: 1.5; }
        .ttd-box { width: 100%; margin-top: 50px; }
        .ttd-col { width: 45%; float: left; text-align: center; }
        .clear { clear: both; }
        .watermark { 
            position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100px; color: rgba(200, 200, 200, 0.5); border: 5px solid rgba(200, 200, 200, 0.5); padding: 20px;
        }
    </style>
</head>
<body>

    @if($isDraft)
        <div class="watermark">DRAFT</div>
    @endif

    <div class="header">
        <h3 style="margin:0">PEMERINTAH KABUPATEN GUNUNGKIDUL</h3>
        <h3 style="margin:0">KECAMATAN PONJONG</h3>
        <h2 style="margin:0">DUSUN GENJAHAN</h2>
    </div>

    <div class="judul">
        <h3><u>NOTULEN RAPAT {{ strtoupper($rapat->jenis_rapat) }}</u></h3>
    </div>

    <table class="meta-table">
        <tr><td width="150">Hari / Tanggal</td><td>: {{ \Carbon\Carbon::parse($rapat->tanggal)->isoFormat('dddd, D MMMM Y') }}</td></tr>
        <tr><td>Waktu</td><td>: {{ date('H:i', strtotime($rapat->waktu_mulai)) }} WIB - Selesai</td></tr>
        <tr><td>Tempat</td><td>: {{ $rapat->tempat }}</td></tr>
        <tr><td>Pimpinan Rapat</td><td>: {{ $rapat->pimpinan_rapat }}</td></tr>
        <tr><td>Agenda</td><td>: {{ $rapat->agenda_utama }}</td></tr>
        <tr><td>Jumlah Peserta</td><td>: {{ $rapat->pesertas->count() }} Orang (Daftar Hadir Terlampir)</td></tr>
    </table>

    <div class="content">
        <h4>A. PEMBAHASAN</h4>
        <div>{!! nl2br(e($rapat->isi_pembahasan)) !!}</div>

        <h4>B. KEPUTUSAN / KESIMPULAN</h4>
        @if($rapat->keputusans->count() > 0)
            <ol>
                @foreach($rapat->keputusans as $kpt)
                    <li>
                        <strong>[No: {{ $kpt->nomor_keputusan ?? 'DRAFT' }}]</strong><br>
                        {{ $kpt->isi_keputusan }}
                    </li>
                @endforeach
            </ol>
        @else
            <p><i>- Tidak ada keputusan mengikat yang diambil -</i></p>
        @endif
    </div>

    <div class="ttd-box">
        <div class="ttd-col">
            <br>Notulis,<br><br><br><br>
            <b><u>{{ $rapat->notulis }}</u></b>
        </div>
        <div class="ttd-col" style="float: right;">
            Mengetahui,<br>
            Kepala Dukuh,<br><br><br><br>
            <b><u>{{ $dukuh ? $dukuh->nama : '....................' }}</u></b>
        </div>
        <div class="clear"></div>
    </div>

    <div style="page-break-before: always;"></div>

    <div class="judul">
        <h4>LAMPIRAN: DAFTAR HADIR</h4>
    </div>
    <table border="1" cellspacing="0" cellpadding="5" width="100%">
        <thead>
            <tr style="background: #eee;">
                <th width="5%">No</th>
                <th>Nama Peserta</th>
                <th>Jabatan / Unsur</th>
                <th>Ket</th>
                <th width="20%">Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rapat->pesertas as $i => $p)
            <tr>
                <td align="center">{{ $i+1 }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->jabatan }}</td>
                <td align="center">{{ $p->status_kehadiran }}</td>
                <td></td> 
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>