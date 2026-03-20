<!DOCTYPE html>
<html>
<head>
    <title>Cetak Surat - {{ $surat->penduduk->nik }}</title>
    <style>
        @page { margin: 2cm 2cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; line-height: 1.3; }
        
        /* HEADER / KOP SURAT */
        .header { text-align: center; font-weight: bold; text-transform: uppercase; margin-bottom: 10px; border-bottom: 3px double black; padding-bottom: 5px; }
        .header h3, .header h4 { margin: 0; }
        
        /* JUDUL & NOMOR */
        .nomor-surat { text-align: center; margin-bottom: 15px; margin-top: 10px; }
        .judul-surat { text-decoration: underline; margin-bottom: 2px; font-size: 14pt; text-transform: uppercase; }
        
        /* KONTEN UTAMA */
        .content { margin-left: 10px; margin-right: 10px; text-align: justify; }
        .table-data { width: 100%; margin-top: 5px; margin-bottom: 10px; }
        .table-data td { vertical-align: top; padding: 1px 0; }
        .label { width: 170px; } 
        .titik { width: 10px; text-align: center; }
        .isi { font-weight: bold; }

        /* WATERMARK DRAFT */
        .watermark {
            position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 60px; font-weight: bold; color: rgba(255, 0, 0, 0.15); border: 5px dashed rgba(255, 0, 0, 0.15);
            padding: 20px; z-index: -1; text-align: center; width: 80%;
        }
        
        /* LAYOUT TANDA TANGAN 3 PILAR */
        .ttd-wrapper { margin-top: 20px; width: 100%; }
        .ttd-row-1 { width: 100%; margin-bottom: 5px; overflow: auto; }
        .ttd-box-left { width: 40%; float: left; text-align: center; }
        .ttd-box-right { width: 40%; float: right; text-align: center; }
        .ttd-row-2 { width: 100%; text-align: center; clear: both; padding-top: 0px; }
        .ttd-box-center { width: 50%; margin: 0 auto; text-align: center; }
        .ttd-space { height: 70px; }
    </style>
</head>
<body>

    {{-- 1. LOGIKA DATA --}}
    @php
        // Ambil data detail JSON dan ubah jadi Object biar enak dipanggil (->nama)
        $data = (object) ($surat->data_tambahan ?? []);

        // Mapping Judul Surat Otomatis
        $mapJudul = [
            'surat_pengantar'               => 'SURAT PENGANTAR',
            'surat_keterangan_domisili'     => 'SURAT KETERANGAN DOMISILI',
            'surat_keterangan_usaha'        => 'SURAT KETERANGAN USAHA',
            'surat_keterangan_tidak_mampu'  => 'SURAT KETERANGAN TIDAK MAMPU',
            'surat_keterangan_kelahiran'    => 'SURAT KETERANGAN KELAHIRAN',
            'surat_keterangan_kematian'     => 'SURAT KETERANGAN KEMATIAN',
            'surat_keterangan_pindah'       => 'SURAT KETERANGAN PINDAH',
        ];
        $judul = $mapJudul[$surat->jenis_surat] ?? 'SURAT KETERANGAN';
    @endphp

    {{-- 2. WATERMARK JIKA DRAFT --}}
    @if(isset($is_draft) && $is_draft)
        <div class="watermark">DRAFT / BELUM SAH</div>
    @endif

    {{-- 3. KOP SURAT --}}
    <div class="header">
        <h4>PEMERINTAH KABUPATEN GUNUNGKIDUL</h4>
        <h4>KECAMATAN PONJONG</h4>
        <h3>KELURAHAN GENJAHAN</h3>
        <h4>DUSUN KERJO 1</h4>
    </div>

    {{-- 4. JUDUL & NOMOR --}}
    <div class="nomor-surat">
        <h3 class="judul-surat">{{ $judul }}</h3>
        <span>Nomor: {{ (isset($is_draft) && $is_draft) ? 'DRAFT / MENUNGGU VALIDASI' : $surat->no_surat }}</span>
    </div>

    <div class="content">

        {{-- ================================================================= --}}
        {{-- KASUS 1: SURAT KETERANGAN KELAHIRAN --}}
        {{-- ================================================================= --}}
        @if($surat->jenis_surat == 'surat_keterangan_kelahiran')
            <p>Yang bertanda tangan di bawah ini Ketua RT {{ $surat->penduduk->no_rt }} / RW {{ $surat->penduduk->no_rw }} Dusun Kerjo 1, Kelurahan Genjahan, menerangkan bahwa telah lahir seorang anak:</p>
            <table class="table-data">
                <tr><td class="label">Nama Bayi</td><td class="titik">:</td><td class="isi">{{ strtoupper($data->nama_bayi ?? '-') }}</td></tr>
                <tr><td class="label">Jenis Kelamin</td><td class="titik">:</td><td class="isi">{{ $data->jk_bayi ?? '-' }}</td></tr>
                <tr><td class="label">Hari, Tgl Lahir</td><td class="titik">:</td><td class="isi">
                    {{ isset($data->tgl_lahir_bayi) ? \Carbon\Carbon::parse($data->tgl_lahir_bayi)->translatedFormat('l, d F Y') : '-' }}
                </td></tr>
                <tr><td class="label">Pukul</td><td class="titik">:</td><td class="isi">
                    {{ isset($data->tgl_lahir_bayi) ? \Carbon\Carbon::parse($data->tgl_lahir_bayi)->format('H:i') : '-' }} WIB
                </td></tr>
                <tr><td class="label">Tempat Lahir</td><td class="titik">:</td><td class="isi">{{ $data->tempat_lahir_bayi ?? '-' }}</td></tr>
                <tr><td class="label">Anak Ke-</td><td class="titik">:</td><td class="isi">{{ $data->anak_ke ?? '-' }}</td></tr>
            </table>
            <p>Adalah anak kandung dari pasangan suami istri:</p>
            <table class="table-data">
                <tr><td class="label">Nama Ayah</td><td class="titik">:</td><td class="isi">{{ strtoupper($data->nama_ayah ?? '-') }}</td></tr>
                <tr><td class="label">Nama Ibu</td><td class="titik">:</td><td class="isi">{{ strtoupper($data->nama_ibu ?? '-') }}</td></tr>
                <tr><td class="label">Alamat</td><td class="titik">:</td><td class="isi">{{ $surat->penduduk->alamat_lengkap }}</td></tr>
            </table>

        {{-- ================================================================= --}}
        {{-- KASUS 2: SURAT KETERANGAN KEMATIAN --}}
        {{-- ================================================================= --}}
        @elseif($surat->jenis_surat == 'surat_keterangan_kematian')
            <p>Yang bertanda tangan di bawah ini Ketua RT {{ $surat->penduduk->no_rt }} / RW {{ $surat->penduduk->no_rw }} Dusun Kerjo 1, Kelurahan Genjahan, menerangkan bahwa warga kami:</p>
            <table class="table-data">
                <tr><td class="label">Nama Lengkap</td><td class="titik">:</td><td class="isi">{{ strtoupper($surat->penduduk->nama) }}</td></tr>
                <tr><td class="label">NIK</td><td class="titik">:</td><td class="isi">{{ $surat->penduduk->nik }}</td></tr>
                <tr><td class="label">Umur</td><td class="titik">:</td><td class="isi">
                    {{ \Carbon\Carbon::parse($surat->penduduk->tgl_lahir)->age }} Tahun
                </td></tr>
                <tr><td class="label">Alamat</td><td class="titik">:</td><td class="isi">{{ $surat->penduduk->alamat_lengkap }}</td></tr>
            </table>
            <p>Telah meninggal dunia pada:</p>
            <table class="table-data">
                <tr><td class="label">Hari, Tanggal</td><td class="titik">:</td><td class="isi">
                    {{ isset($data->tgl_meninggal) ? \Carbon\Carbon::parse($data->tgl_meninggal)->translatedFormat('l, d F Y') : '-' }}
                </td></tr>
                <tr><td class="label">Pukul</td><td class="titik">:</td><td class="isi">{{ $data->jam_meninggal ?? '-' }} WIB</td></tr>
                <tr><td class="label">Tempat Meninggal</td><td class="titik">:</td><td class="isi">{{ $data->tempat_meninggal ?? '-' }}</td></tr>
                <tr><td class="label">Penyebab</td><td class="titik">:</td><td class="isi">{{ $data->penyebab_meninggal ?? '-' }}</td></tr>
            </table>

        {{-- ================================================================= --}}
        {{-- KASUS 3: SURAT UMUM (PENGANTAR, USAHA, PINDAH, DOMISILI, SKTM) --}}
        {{-- ================================================================= --}}
        @else
            <p>Yang bertanda tangan di bawah ini Ketua RT {{ $surat->penduduk->no_rt }} / RW {{ $surat->penduduk->no_rw }} Dusun Kerjo 1, Kelurahan Genjahan, Kecamatan Ponjong, Kabupaten Gunungkidul, menerangkan dengan sebenarnya bahwa:</p>

            {{-- Biodata Penduduk (Dipakai oleh semua jenis surat di bawah ini) --}}
            <table class="table-data">
                <tr><td class="label">Nama Lengkap</td><td class="titik">:</td><td class="isi">{{ strtoupper($surat->penduduk->nama) }}</td></tr>
                <tr><td class="label">NIK</td><td class="titik">:</td><td class="isi">{{ $surat->penduduk->nik }}</td></tr>
                <tr><td class="label">Tempat, Tgl Lahir</td><td class="titik">:</td><td class="isi">
                    {{ $surat->penduduk->tempat_lahir }}, {{ \Carbon\Carbon::parse($surat->penduduk->tgl_lahir)->translatedFormat('d F Y') }}
                </td></tr>
                <tr><td class="label">Jenis Kelamin</td><td class="titik">:</td><td class="isi">
                    {{ (strtoupper($surat->penduduk->jenis_kelamin)[0] == 'L') ? 'Laki-laki' : 'Perempuan' }}
                </td></tr>
                <tr><td class="label">Pekerjaan</td><td class="titik">:</td><td class="isi">{{ $surat->penduduk->pekerjaan ?? '-' }}</td></tr>
                <tr><td class="label">Alamat</td><td class="titik">:</td><td class="isi">{{ $surat->penduduk->alamat_lengkap }}</td></tr>
            </table>

            {{-- KONTEN SPESIFIK --}}
            @if($surat->jenis_surat == 'surat_keterangan_usaha')
                <p>Orang tersebut di atas adalah benar-benar warga kami dan memiliki usaha:</p>
                <table class="table-data" style="margin-left: 20px;">
                    <tr><td class="label">Nama Usaha</td><td class="titik">:</td><td class="isi">{{ strtoupper($data->nama_usaha ?? '-') }}</td></tr>
                    <tr><td class="label">Jenis Usaha</td><td class="titik">:</td><td class="isi">{{ $data->jenis_usaha ?? '-' }}</td></tr>
                    <tr><td class="label">Lokasi Usaha</td><td class="titik">:</td><td class="isi">{{ $data->alamat_usaha ?? 'Sama dengan alamat rumah' }}</td></tr>
                </table>

            @elseif($surat->jenis_surat == 'surat_keterangan_pindah')
                <p>Orang tersebut bermaksud <b>PINDAH TEMPAT TINGGAL</b> dengan rincian:</p>
                <table class="table-data" style="margin-left: 20px;">
                    <tr><td class="label">Pindah Ke</td><td class="titik">:</td><td class="isi">{{ $data->alamat_pindah ?? '-' }}</td></tr>
                    <tr><td class="label">Alasan Pindah</td><td class="titik">:</td><td class="isi">{{ $data->alasan_pindah ?? '-' }}</td></tr>
                    <tr><td class="label">Pengikut</td><td class="titik">:</td><td class="isi">{{ $data->jumlah_pengikut ?? 0 }} Orang</td></tr>
                </table>

            @elseif($surat->jenis_surat == 'surat_keterangan_domisili')
                <p>Adalah benar-benar warga yang <b>BERDOMISILI</b> dan menetap di Dusun Kerjo 1, Kelurahan Genjahan, Kecamatan Ponjong.</p>
                <p>Surat keterangan ini dipergunakan untuk keperluan: <b>{{ $data->keperluan ?? $surat->keterangan }}</b></p>

            @elseif($surat->jenis_surat == 'surat_keterangan_tidak_mampu')
                <p>Adalah benar-benar warga kami yang tergolong keluarga <b>TIDAK MAMPU (PRA-SEJAHTERA)</b>.</p>
                <p>Surat keterangan ini dipergunakan untuk keperluan: <b>{{ $data->keperluan ?? $surat->keterangan }}</b></p>

            @else
                {{-- Surat Pengantar Umum --}}
                <p>Surat pengantar ini diberikan untuk keperluan: <br><b>{{ strtoupper($surat->keterangan) }}</b></p>
            @endif

        @endif

        <p>Demikian surat ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
        
        <p style="text-align: right; margin-right: 20px;">
            Kerjo 1, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </p>
    </div>

   {{-- 5. TANDA TANGAN (3 PILAR: RT, RW, DUKUH) --}}
<div class="ttd-wrapper">
    <div class="ttd-row-1">
        <div class="ttd-box-left">
            <p>Mengetahui,<br>Ketua RW {{ $surat->penduduk->no_rw }}</p>
            <div class="ttd-space"></div>
            <p style="font-weight: bold; text-decoration: underline;">
                {{ strtoupper($rw->nama ?? 'BELUM DITETAPKAN') }}
            </p>
        </div>

        <div class="ttd-box-right">
            <p>Ketua RT {{ $surat->penduduk->no_rt }}</p>
            <div class="ttd-space"></div>
            <p style="font-weight: bold; text-decoration: underline;">
                {{ strtoupper($rt->nama ?? 'BELUM DITETAPKAN') }}
            </p>
        </div>
    </div>

    <div class="ttd-row-2">
        <div class="ttd-box-center">
            <p>Mengetahui / Mengesahkan,<br>Kepala Dukuh</p>
            <div class="ttd-space"></div>
            <p style="font-weight: bold; text-decoration: underline;">
                {{ strtoupper($dukuh->nama ?? 'BELUM DITETAPKAN') }}
            </p>
        </div>
    </div>
</div>


</body>
</html>