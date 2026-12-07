<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Progres Bimbingan — {{ $dosen->user->name }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 13mm 14mm 17mm 14mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 8.5pt;
            line-height: 1.4;
            color: #0B1326;
            margin: 0;
            padding: 0;
        }
        .kop {
            background-color: #0B1326;
            color: #FFFFFF;
            padding: 12px 16px;
            border-bottom: 4px solid #5B93A4;
            border-radius: 5px 5px 0 0;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-title {
            font-size: 11.5pt;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .kop-sub {
            font-size: 7.8pt;
            color: #D0EBE2;
            margin-top: 2px;
        }
        .meta-bar {
            background: #F7FBFA;
            border: 1px solid #CFE0DD;
            border-top: none;
            border-radius: 0 0 5px 5px;
            padding: 10px 14px;
            margin-bottom: 12px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 12px -8px;
        }
        .kpi-card {
            background: #FFFFFF;
            border: 1px solid #CFE0DD;
            border-left: 3px solid #2B4963;
            border-radius: 4px;
            padding: 7px 10px;
        }
        .kpi-card.approved { border-left-color: #15803D; }
        .kpi-card.pending { border-left-color: #B45309; }
        .kpi-card.rejected { border-left-color: #B91C1C; }
        .kpi-label {
            font-size: 7pt;
            text-transform: uppercase;
            color: #5A6F80;
            font-weight: bold;
        }
        .kpi-val {
            font-size: 13pt;
            font-weight: bold;
            color: #0B1326;
            margin-top: 1px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.8pt;
        }
        table.data-table th {
            background-color: #2B4963;
            color: #FFFFFF;
            font-weight: bold;
            text-align: left;
            padding: 6px 7px;
            border: 1px solid #2B4963;
            font-size: 7.2pt;
            text-transform: uppercase;
        }
        table.data-table th.center,
        table.data-table td.center {
            text-align: center;
        }
        table.data-table td {
            padding: 5.5px 7px;
            border: 1px solid #D7E5E2;
            vertical-align: middle;
        }
        table.data-table tbody tr:nth-child(even) td {
            background-color: #FAFDFC;
        }
        table.data-table tfoot td {
            background-color: #E9F5F1;
            font-weight: bold;
            border: 1px solid #BFD5D0;
            padding: 6.5px 7px;
        }
        .mono {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 7.5pt;
        }
        .c-ok { color: #15803D; font-weight: bold; }
        .c-wait { color: #B45309; font-weight: bold; }
        .c-rej { color: #B91C1C; font-weight: bold; }
        .sign-wrap {
            margin-top: 18px;
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        .sign-box {
            width: 240px;
            text-align: left;
            font-size: 8.2pt;
        }
        .sign-space {
            height: 48px;
        }
    </style>
</head>
<body>
    <div class="kop">
        <table class="kop-table">
            <tr>
                <td>
                    <div class="kop-title">INSTITUT TEKNOLOGI BANGKALAN</div>
                    <div class="kop-sub">Laporan Rekapitulasi Progres Sertifikat &amp; Portofolio Mahasiswa Perwalian</div>
                </td>
                <td style="text-align: right; font-size: 7.8pt; color: #D0EBE2;">
                    <div><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
                    <div><strong>Filter Angkatan:</strong> {{ $angkatan ?: 'Semua Angkatan' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="meta-bar">
        <table class="meta-table">
            <tr>
                <td style="width: 38%;"><strong>Dosen Pembimbing:</strong> {{ $dosen->user->name }}</td>
                <td style="width: 22%;"><strong>NIDN:</strong> <span class="mono">{{ $dosen->nidn }}</span></td>
                <td style="width: 26%;"><strong>Program Studi:</strong> {{ $dosen->programStudi->nama }}</td>
                <td style="width: 14%; text-align: right;"><strong>Total:</strong> {{ $mahasiswas->count() }} Mahasiswa</td>
            </tr>
        </table>
    </div>

    <table class="kpi-table">
        <tr>
            <td style="width: 25%;">
                <div class="kpi-card">
                    <div class="kpi-label">Mahasiswa Perwalian</div>
                    <div class="kpi-val">{{ $mahasiswas->count() }}</div>
                </div>
            </td>
            <td style="width: 25%;">
                <div class="kpi-card approved">
                    <div class="kpi-label">Sertifikat Disetujui</div>
                    <div class="kpi-val" style="color: #15803D;">{{ $mahasiswas->sum('disetujui_count') }}</div>
                </div>
            </td>
            <td style="width: 25%;">
                <div class="kpi-card pending">
                    <div class="kpi-label">Menunggu Verifikasi</div>
                    <div class="kpi-val" style="color: #B45309;">{{ $mahasiswas->sum('menunggu_count') }}</div>
                </div>
            </td>
            <td style="width: 25%;">
                <div class="kpi-card rejected">
                    <div class="kpi-label">Ditolak / Perlu Revisi</div>
                    <div class="kpi-val" style="color: #B91C1C;">{{ $mahasiswas->sum('ditolak_count') }}</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="center" style="width: 26px;">No</th>
                <th style="width: 90px;">NIM</th>
                <th>Nama Mahasiswa</th>
                <th style="width: 112px;">Prodi / Angkatan</th>
                <th style="width: 92px;">No. HP / WA</th>
                <th class="center" style="width: 58px;">Disetujui</th>
                <th class="center" style="width: 60px;">Menunggu</th>
                <th class="center" style="width: 52px;">Ditolak</th>
                <th class="center" style="width: 58px;">Portofolio</th>
                <th class="center" style="width: 54px;">Keahlian</th>
                <th class="center" style="width: 54px;">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswas as $index => $mhs)
                <tr>
                    <td class="center mono">{{ $index + 1 }}</td>
                    <td class="mono" style="font-weight: bold;">{{ $mhs->nim }}</td>
                    <td>
                        <div style="font-weight: bold;">{{ $mhs->user->name }}</div>
                        <div class="mono" style="font-size: 6.8pt; color: #5A6F80;">{{ $mhs->user->email }}</div>
                    </td>
                    <td>{{ $mhs->programStudi->kode_prodi }} · {{ $mhs->angkatan }}</td>
                    <td class="mono">{{ $mhs->no_hp ?: '-' }}</td>
                    <td class="center mono c-ok">{{ $mhs->disetujui_count }}</td>
                    <td class="center mono c-wait">{{ $mhs->menunggu_count }}</td>
                    <td class="center mono c-rej">{{ $mhs->ditolak_count }}</td>
                    <td class="center mono">{{ $mhs->portofolios_count }}</td>
                    <td class="center mono">{{ $mhs->keahlians_count }}</td>
                    <td class="center mono">{{ $mhs->catatan_pembimbings_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="center" style="padding: 16px; color: #5A6F80;">Belum ada data mahasiswa perwalian pada filter ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($mahasiswas->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="5" style="text-transform: uppercase; font-size: 7.5pt;">Total Keseluruhan ({{ $mahasiswas->count() }} Mahasiswa)</td>
                    <td class="center mono c-ok">{{ $mahasiswas->sum('disetujui_count') }}</td>
                    <td class="center mono c-wait">{{ $mahasiswas->sum('menunggu_count') }}</td>
                    <td class="center mono c-rej">{{ $mahasiswas->sum('ditolak_count') }}</td>
                    <td class="center mono">{{ $mahasiswas->sum('portofolios_count') }}</td>
                    <td class="center mono">{{ $mahasiswas->sum('keahlians_count') }}</td>
                    <td class="center mono">{{ $mahasiswas->sum('catatan_pembimbings_count') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <table class="sign-wrap">
        <tr>
            <td style="width: 68%; vertical-align: bottom; font-size: 7.5pt; color: #5A6F80;">
                Dokumen ini dihasilkan secara resmi melalui sistem LokEding Institut Teknologi Bangkalan.
            </td>
            <td style="width: 32%; vertical-align: top;">
                <div class="sign-box">
                    <div>Bangkalan, {{ now()->translatedFormat('d F Y') }}</div>
                    <div>Dosen Pembimbing Akademik,</div>
                    <div class="sign-space"></div>
                    <div style="font-weight: bold; text-decoration: underline;">{{ $dosen->user->name }}</div>
                    <div class="mono">NIDN. {{ $dosen->nidn }}</div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
