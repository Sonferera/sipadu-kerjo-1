<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Penduduk</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 16px; }
        .header p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #000; padding: 4px; vertical-align: top; }
        th { background-color: #f0f0f0; }
        
        /* Grouping Style */
        .kk-group { border-top: 2px solid #000; }
        .kk-header { background-color: #e6e6e6; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN DATA PENDUDUK</h2>
        <p>DUSUN GENJAHAN, PONJONG, GUNUNGKIDUL</p>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="12%">NIK</th>
                <th width="18%">Nama Lengkap</th>
                <th width="3%">L/P</th>
                <th width="10%">TTL</th>
                <th width="8%">SHDK</th>
                <th width="8%">Status</th> <th width="10%">Pendidikan</th>
                <th width="10%">Pekerjaan</th>
                <th width="18%">Alamat</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $currentKK = null; 
                $no = 1;
            @endphp

            @foreach($penduduks as $p)
                {{-- JIKA KK BERUBAH, BUAT HEADER BARU --}}
                @if($currentKK != $p->no_kk)
                    @php $currentKK = $p->no_kk; @endphp
                    <tr class="kk-header">
                        {{-- Colspan diubah jadi 10 karena ada tambahan kolom Status --}}
                        <td colspan="10" style="text-align: left; padding: 5px 10px;">
                            <strong>NO KK: {{ $p->no_kk }}</strong> 
                            <span style="font-weight: normal; margin-left: 10px;">(RT {{ $p->no_rt }} / RW {{ $p->no_rw }})</span>
                        </td>
                    </tr>
                @endif

                <tr>
                    <td style="text-align: center;">{{ $no++ }}</td>
                    <td>{{ $p->nik }}</td>
                    <td>
                        {{ $p->nama }} 
                        @if($p->is_kepala_keluarga) 
                            <b>(Kepala)</b>
                        @endif
                    </td>
                    {{-- Pastikan hanya L/P --}}
                    <td style="text-align: center;">{{ $p->jenis_kelamin }}</td>
                    <td>{{ $p->tempat_lahir }}, {{ $p->tgl_lahir ? date('d-m-Y', strtotime($p->tgl_lahir)) : '-' }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $p->status_dalam_kk)) }}</td>
                    
                    {{-- MENAMPILKAN STATUS KEPENDUDUKAN --}}
                    <td>{{ ucfirst($p->status_penduduk) }}</td>
                    
                    <td>{{ $p->pendidikan_terakhir }}</td>
                    <td>{{ $p->pekerjaan }}</td>
                    <td>{{ $p->alamat_lengkap }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: right; page-break-inside: avoid;">
        <p>Mengetahui,</p>
        
        <p style="margin-bottom: 60px;">
            {{ $pejabat ? $pejabat->jabatan : 'Kepala Dukuh' }}
        </p>
        
        <p>
            <strong style="text-decoration: underline;">
                {{ $pejabat ? strtoupper($pejabat->nama) : '(..........................)' }}
            </strong>
        </p>
        
        @if($pejabat && $pejabat->nip)
            <p>NIP. {{ $pejabat->nip }}</p>
        @endif
    </div>

</body>
</html>