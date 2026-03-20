<!DOCTYPE html>
<html>
<head>
    <title>Buku Ekspedisi Surat</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2, .header h3 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 5px 8px; vertical-align: top; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .text-mono { font-family: monospace; }
    </style>
</head>
<body>

    <div class="header">
        <h2>BUKU EKSPEDISI SURAT KELUAR</h2>
        <h3>Periode: {{ DateTime::createFromFormat('!m', $bulan)->format('F') }} {{ $tahun }}</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="20%">Nomor Surat</th>
                <th width="25%">Perihal / Jenis Surat</th>
                <th width="25%">Ditujukan Kepada (Warga)</th>
                <th width="13%">Ket (RT/RW)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $d)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $d->updated_at->format('d/m/Y') }}</td>
                <td class="text-mono">{{ $d->no_surat }}</td>
                <td style="text-transform: uppercase; font-size: 9pt;">
                    {{ str_replace('_', ' ', $d->jenis_surat) }}
                </td>
                <td>
                    <strong>{{ $d->penduduk->nama }}</strong><br>
                    <span style="font-size: 8pt;">NIK: {{ $d->penduduk->nik }}</span>
                </td>
                <td class="text-center">
                    RT {{ $d->penduduk->no_rt }} / RW {{ $d->penduduk->no_rw }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; font-size: 9pt; font-style: italic;">
        Dicetak otomatis oleh Sistem SIPADU pada: {{ date('d/m/Y H:i') }}
    </div>

</body>
</html>