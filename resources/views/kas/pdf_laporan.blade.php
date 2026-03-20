<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kas</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2, .header h3 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background-color: #f0f0f0; }
        
        /* WATERMARK DRAFT */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100px;
            color: rgba(255, 0, 0, 0.15);
            font-weight: bold;
            z-index: -1000;
            border: 5px solid rgba(255, 0, 0, 0.15);
            padding: 20px;
        }

        /* TANDA TANGAN PIRAMIDA TERBALIK */
        .ttd-container {
            margin-top: 40px;
            width: 100%;
        }
        .ttd-row-1 {
            width: 100%;
            margin-bottom: 60px; /* Jarak ke Dukuh */
        }
        .ttd-box {
            width: 35%; /* Kotak TTD Kiri & Kanan */
            display: inline-block;
            text-align: center;
            vertical-align: top;
        }
        .spacer {
            width: 28%; /* Spasi tengah */
            display: inline-block;
        }
        .ttd-row-2 {
            width: 100%;
            text-align: center;
        }
        .nama { font-weight: bold; text-decoration: underline; margin-top: 60px; }
        .jabatan { font-weight: bold; margin-bottom: 5px; }
    </style>
</head>
<body>

    @if($isDraft)
        <div class="watermark">DRAFT</div>
    @endif

    <div class="header">
        <h2>BUKU KAS UMUM</h2>
        <h3>DUSUN GENJAHAN</h3>
        <p>Bulan: {{ \Carbon\Carbon::create(null, $bulan)->isoFormat('MMMM') }} {{ $tahun }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Uraian</th>
                <th>Masuk (Rp)</th>
                <th>Keluar (Rp)</th>
                <th>Saldo (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="4" style="text-align: right; font-weight: bold;">Saldo Awal</td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($saldoAwal, 0, ',', '.') }}</td>
            </tr>
            @php $saldo = $saldoAwal; @endphp
            @foreach($data as $d)
                @php
                    if($d->jenis == 'masuk') $saldo += $d->nominal;
                    else $saldo -= $d->nominal;
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($d->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $d->uraian }}</td>
                    <td style="text-align: right;">{{ $d->jenis == 'masuk' ? number_format($d->nominal, 0, ',', '.') : '-' }}</td>
                    <td style="text-align: right;">{{ $d->jenis == 'keluar' ? number_format($d->nominal, 0, ',', '.') : '-' }}</td>
                    <td style="text-align: right;">{{ number_format($saldo, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr style="background-color: #f0f0f0; font-weight: bold;">
                <td colspan="4" style="text-align: right;">Saldo Akhir</td>
                <td style="text-align: right;">{{ number_format($saldo, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- AREA TANDA TANGAN (PIRAMIDA TERBALIK) --}}
    <div class="ttd-container">
        {{-- BARIS 1: BENDAHARA & RW --}}
        <div class="ttd-row-1">
            <div class="ttd-box" style="float: left;">
                <div class="jabatan">Bendahara</div>
                <br>
                <div class="nama">{{ $bendahara->nama ?? 'Belum ada Bendahara'}}</div>
            </div>
            
            <div class="ttd-box" style="float: right;">
                <div class="jabatan">Ketua RW</div>
                <br>
                <div class="nama">{{ $ketuaRw->nama ?? 'Belum ada Ketua RW' }}</div>
            </div>
            <div style="clear: both;"></div>
        </div>

        {{-- BARIS 2: DUKUH (DI TENGAH BAWAH) --}}
        <div class="ttd-row-2">
            <div class="jabatan">Mengetahui,<br>Kepala Dukuh</div>
            <br>
            <div class="nama">{{ $dukuh->nama ?? 'Belum ada Dukuh' }}</div>
        </div>
    </div>

</body>
</html>