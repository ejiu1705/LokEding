<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Verifikasi Sertifikat — BAAK Institut Teknologi Bangkalan</title>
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
            font-size: 8.2pt;
            line-height: 1.38;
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
            padding: 9px 14px;
            margin-bottom: 12px;
            font-size: 7.8pt;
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
            padding: 6px 10px;
        }
        .kpi-card.approved { border-left-color: #15803D; }
        .kpi-card.pending { border-left-color: #B45309; }
        .kpi-card.rejected { border-left-color: #B91C1C; }
        .kpi-label {
            font-size: 6.8pt;
            text-transform: uppercase;
            color: #5A6F80;
            font-weight: bold;
        }
        .kpi-val {
            font-size: 12.5pt;
            font-weight: bold;
            color: #0B1326;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.4pt;
        }
        table.data-table th {
            background-color: #2B4963;
            color: #FFFFFF;
            font-weight: bold;
            text-align: left;
            padding: 6px 6px;
            border: 1px solid #2B4963;
            font-size: 7pt;
            text-transform: uppercase;
        }
        table.data-table td {
            padding: 5px 6px;
            border: 1px solid #D7E5E2;
            vertical-align: top;
        }
        table.data-table tbody tr:nth-child(even) td {
            background-color: #FAFDFC;
        }
        .mono {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 7pt;
        }
        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 6.8pt;
            font-weight: bold;
        }
        .badge-disetujui { background: #E6F6EC; color: #15803D; }
        .badge-menunggu { background: #FEF3DF; color: #B45309; }
        .badge-ditolak { background: #FCE9E9; color: #B91C1C; }
        .sign-wrap {
            margin-top: 16px;
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <div class="kop">
        <table class="kop-table">
            <tr>
                <td>
                    <div class="kop-title">INSTITUT TEKNOLOGI BANGKALAN</div>
                    <div class="kop-sub">Rekapitulasi Verifikasi Sertifikat Mahasiswa — Biro Administrasi Akademik &amp; Kemahasiswaan (BAAK)</div>
                </td>
                <td style="text-align: right; font-size: 7.6pt; color: #D0EBE2;">
                    <div><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
                    <div><strong>Dicetak Oleh:</strong> {{ $admin->name }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="meta-bar">
        <strong>Filter Aktif:</strong>
        Status: {{ $filterLabel['status'] }} &nbsp;|&nbsp;
        Kategori: {{ $filterLabel['kategori'] }} &nbsp;|&nbsp;
        Program Studi: {{ $filterLabel['prodi'] }}
        @if ($filterLabel['cari'] !== '')
            &nbsp;|&nbsp; Kata Kunci: "{{ $filterLabel['cari'] }}"
        @endif
    </div>

    <table class="kpi-table">
        <tr>
            <td style="width: 25%;">
                <div class="kpi-card">
                    <div class="kpi-label">Total Sertifikat</div>
                    <div class="kpi-val">{{ $rows->count() }}</div>
                </div>
            </td>
            <td style="width: 25%;">
                <div class="kpi-card approved">
                    <div class="kpi-label">Disetujui</div>
                    <div class="kpi-val" style="color: #15803D;">{{ $rows->where('status_verifikasi', 'disetujui')->count() }}</div>
                </div>
            </td>
            <td style="width: 25%;">
                <div class="kpi-card pending">
                    <div class="kpi-label">Menunggu</div>
                    <div class="kpi-val" style="color: #B45309;">{{ $rows->where('status_verifikasi', 'menunggu')->count() }}</div>
                </div>
            </td>
            <td style="width: 25%;">
                <div class="kpi-card rejected">
                    <div class="kpi-label">Ditolak</div>
                    <div class="kpi-val" style="color: #B91C1C;">{{ $rows->where('status_verifikasi', 'ditolak')->count() }}</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 24px; text-align: center;">No</th>
                <th style="width: 138px;">Mahasiswa &amp; NIM</th>
                <th style="width: 58px;">Prodi</th>
                <th>Judul Sertifikat &amp; Nomor</th>
                <th style="width: 86px;">Kategori</th>
                <th style="width: 112px;">Penyelenggara</th>
                <th style="width: 64px;">Terbit</th>
                <th style="width: 62px; text-align: center;">Status</th>
                <th style="width: 108px;">Verifikator</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $item)
                <tr>
                    <td style="text-align: center;" class="mono">{{ $index + 1 }}</td>
                    <td>
                        <div style="font-weight: bold;">{{ $item->mahasiswa->user->name }}</div>
                        <div class="mono" style="color: #5A6F80;">{{ $item->mahasiswa->nim }}</div>
                    </td>
                    <td class="mono">{{ $item->mahasiswa->programStudi->kode_prodi }} '{{ substr((string) $item->mahasiswa->angkatan, -2) }}</td>
                    <td>
                        <div style="font-weight: bold;">{{ $item->judul }}</div>
                        <div class="mono" style="color: #2B4963;">{{ $item->nomor_sertifikat }}</div>
                    </td>
                    <td>{{ $item->kategori->nama }}</td>
                    <td>{{ $item->penyelenggara }}</td>
                    <td class="mono">{{ $item->tanggal_terbit?->translatedFormat('d M Y') ?? '-' }}</td>
                    <td style="text-align: center;">
                        <span class="badge badge-{{ $item->status_verifikasi }}">{{ ucfirst($item->status_verifikasi) }}</span>
                    </td>
                    <td>
                        <div>{{ $item->verifikasiTerakhir?->admin?->name ?? '-' }}</div>
                        @if ($item->verifikasiTerakhir?->diverifikasi_pada)
                            <div class="mono" style="color: #5A6F80;">{{ $item->verifikasiTerakhir->diverifikasi_pada->translatedFormat('d M Y') }}</div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 16px; color: #5A6F80;">Tidak ada data sertifikat pada filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="sign-wrap">
        <tr>
            <td style="width: 68%; vertical-align: bottom; font-size: 7.4pt; color: #5A6F80;">
                Dokumen resmi BAAK Institut Teknologi Bangkalan · Jl. Raya Telang Teknologi No. 17, Kamal, Bangkalan 69162.
            </td>
            <td style="width: 32%; vertical-align: top; font-size: 8pt;">
                <div>Bangkalan, {{ now()->translatedFormat('d F Y') }}</div>
                <div>Staf Verifikator BAAK,</div>
                <div style="height: 44px;"></div>
                <div style="font-weight: bold; text-decoration: underline;">{{ $admin->name }}</div>
                <div class="mono">{{ $admin->email }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
