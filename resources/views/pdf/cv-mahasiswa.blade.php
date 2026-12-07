<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>CV &amp; Portofolio — {{ $mahasiswa->user->name }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 14mm 18mm 14mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9pt;
            line-height: 1.45;
            color: #0B1326;
            margin: 0;
            padding: 0;
        }
        .kop {
            background-color: #0B1326;
            color: #FFFFFF;
            padding: 14px 18px;
            border-bottom: 4px solid #5B93A4;
            border-radius: 6px 6px 0 0;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-inst {
            font-size: 11pt;
            font-weight: bold;
            letter-spacing: 0.6px;
            color: #FFFFFF;
        }
        .kop-sub {
            font-size: 7.5pt;
            color: #D0EBE2;
            margin-top: 2px;
        }
        .kop-badge {
            font-size: 7pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #0B1326;
            background: #D0EBE2;
            padding: 4px 8px;
            border-radius: 3px;
            display: inline-block;
        }
        .identity-box {
            border: 1px solid #CFE0DD;
            border-top: none;
            border-radius: 0 0 6px 6px;
            padding: 14px 16px;
            background: #F7FBFA;
            margin-bottom: 14px;
        }
        .id-table {
            width: 100%;
            border-collapse: collapse;
        }
        .avatar-img {
            width: 66px;
            height: 66px;
            border-radius: 50%;
            border: 2px solid #5B93A4;
            object-fit: cover;
        }
        .avatar-initials {
            width: 66px;
            height: 66px;
            border-radius: 50%;
            background-color: #2B4963;
            color: #D0EBE2;
            text-align: center;
            line-height: 64px;
            font-size: 18pt;
            font-weight: bold;
            border: 2px solid #5B93A4;
        }
        .student-name {
            font-size: 15pt;
            font-weight: bold;
            color: #0B1326;
            margin: 0 0 2px 0;
        }
        .student-headline {
            font-size: 9pt;
            font-weight: bold;
            color: #2B4963;
            margin: 0 0 6px 0;
        }
        .meta-line {
            font-size: 8pt;
            color: #3E5263;
            margin: 2px 0;
        }
        .qr-box {
            text-align: center;
            background: #FFFFFF;
            border: 1px solid #CFE0DD;
            border-radius: 5px;
            padding: 6px;
            width: 82px;
        }
        .qr-box img {
            width: 68px;
            height: 68px;
            display: block;
            margin: 0 auto;
        }
        .qr-caption {
            font-size: 6pt;
            font-weight: bold;
            color: #2B4963;
            letter-spacing: 0.4px;
            margin-top: 3px;
        }
        .section {
            margin-bottom: 14px;
        }
        .section-title {
            font-size: 9.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #2B4963;
            border-bottom: 1.5px solid #2B4963;
            padding-bottom: 3px;
            margin: 0 0 8px 0;
        }
        .bio-text {
            font-size: 8.8pt;
            color: #2C3E50;
            text-align: justify;
            margin: 0;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }
        table.data-table th {
            background-color: #E9F5F1;
            color: #0B1326;
            font-weight: bold;
            text-align: left;
            padding: 6px 7px;
            border: 1px solid #BFD5D0;
            font-size: 7.5pt;
            text-transform: uppercase;
        }
        table.data-table td {
            padding: 6px 7px;
            border: 1px solid #D7E5E2;
            vertical-align: top;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #FAFDFC;
        }
        .item-title {
            font-weight: bold;
            color: #0B1326;
        }
        .item-sub {
            font-size: 7.5pt;
            color: #5A6F80;
            margin-top: 1px;
        }
        .mono {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 7.5pt;
        }
        .porto-card {
            border: 1px solid #D7E5E2;
            border-left: 3px solid #5B93A4;
            background: #FAFDFC;
            padding: 7px 10px;
            margin-bottom: 7px;
            border-radius: 3px;
            page-break-inside: avoid;
        }
        .porto-head {
            width: 100%;
            border-collapse: collapse;
        }
        .porto-tech {
            font-size: 7.5pt;
            color: #2B4963;
            margin-top: 4px;
        }
        .two-col {
            width: 100%;
            border-collapse: collapse;
        }
        .two-col > tbody > tr > td {
            vertical-align: top;
        }
        .skill-row {
            border-bottom: 1px solid #E5F0ED;
            padding: 4px 0;
        }
        .skill-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.2pt;
        }
        .skill-badge {
            font-size: 7pt;
            background: #E9F5F1;
            color: #2B4963;
            padding: 1px 6px;
            border-radius: 3px;
            font-weight: bold;
        }
        .exp-item {
            margin-bottom: 8px;
            padding-left: 8px;
            border-left: 2px solid #5B93A4;
            page-break-inside: avoid;
        }
        .social-box {
            background: #F7FBFA;
            border: 1px solid #D7E5E2;
            border-radius: 4px;
            padding: 8px 10px;
            font-size: 7.8pt;
        }
        .social-item {
            margin-bottom: 3px;
        }
        .muted {
            color: #5A6F80;
        }
        .status-ok {
            color: #15803D;
            font-weight: bold;
            font-size: 7.2pt;
        }
        .status-exp {
            color: #B91C1C;
            font-weight: bold;
            font-size: 7.2pt;
        }
    </style>
</head>
<body>
    <div class="kop">
        <table class="kop-table">
            <tr>
                <td>
                    <div class="kop-inst">INSTITUT TEKNOLOGI BANGKALAN</div>
                    <div class="kop-sub">LokEding — Dokumen CV, Sertifikat Terverifikasi &amp; Portofolio Mahasiswa</div>
                    <div class="kop-sub">Jl. Raya Telang Teknologi No. 17, Kamal, Bangkalan 69162 · baak@campus.itb.ac.id</div>
                </td>
                <td style="text-align: right; vertical-align: middle;">
                    <span class="kop-badge">Dokumen Terverifikasi</span>
                </td>
            </tr>
        </table>
    </div>

    <div class="identity-box">
        <table class="id-table">
            <tr>
                <td style="width: 78px; vertical-align: middle;">
                    @if (! empty($fotoDataUri))
                        <img src="{{ $fotoDataUri }}" alt="{{ $mahasiswa->user->name }}" class="avatar-img">
                    @else
                        <div class="avatar-initials">{{ $mahasiswa->inisial() }}</div>
                    @endif
                </td>
                <td style="vertical-align: middle; padding-right: 10px;">
                    <div class="student-name">{{ $mahasiswa->user->name }}</div>
                    <div class="student-headline">{{ $mahasiswa->headline ?: 'Mahasiswa Aktif ' . $mahasiswa->programStudi->nama }}</div>
                    <div class="meta-line">
                        <strong>NIM:</strong> <span class="mono">{{ $mahasiswa->nim }}</span> &nbsp;|&nbsp;
                        <strong>Program Studi:</strong> {{ $mahasiswa->programStudi->jenjang }} {{ $mahasiswa->programStudi->nama }} ({{ $mahasiswa->angkatan }})
                    </div>
                    <div class="meta-line">
                        <strong>Email:</strong> <span class="mono">{{ $mahasiswa->user->email }}</span>
                        @if ($mahasiswa->no_hp)
                            &nbsp;|&nbsp; <strong>No. HP/WA:</strong> <span class="mono">{{ $mahasiswa->no_hp }}</span>
                        @endif
                    </div>
                    @if ($mahasiswa->dosen)
                        <div class="meta-line">
                            <strong>Dosen Pembimbing:</strong> {{ $mahasiswa->dosen->user->name }} (NIDN {{ $mahasiswa->dosen->nidn }})
                        </div>
                    @endif
                </td>
                <td style="width: 86px; text-align: right; vertical-align: middle;">
                    <div class="qr-box">
                        <img src="{{ $qrCodeDataUri }}" alt="QR Profil">
                        <div class="qr-caption">VERIFIKASI QR</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    @if ($mahasiswa->bio)
        <div class="section">
            <h2 class="section-title">Ringkasan Akademik</h2>
            <p class="bio-text">{{ $mahasiswa->bio }}</p>
        </div>
    @endif

    <div class="section">
        <h2 class="section-title">Sertifikat Terverifikasi BAAK ({{ $mahasiswa->sertifikatDisetujui->count() }})</h2>
        @if ($mahasiswa->sertifikatDisetujui->isEmpty())
            <div class="muted" style="font-size: 8.5pt;">Belum ada sertifikat berstatus disetujui.</div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 26px; text-align: center;">No</th>
                        <th>Judul Sertifikat &amp; Penyelenggara</th>
                        <th style="width: 132px;">Nomor Sertifikat</th>
                        <th style="width: 96px;">Kategori</th>
                        <th style="width: 72px;">Terbit</th>
                        <th style="width: 64px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mahasiswa->sertifikatDisetujui as $index => $srt)
                        <tr>
                            <td style="text-align: center;" class="mono">{{ $index + 1 }}</td>
                            <td>
                                <div class="item-title">{{ $srt->judul }}</div>
                                <div class="item-sub">{{ $srt->penyelenggara }}</div>
                            </td>
                            <td class="mono">{{ $srt->nomor_sertifikat }}</td>
                            <td>{{ $srt->kategori->nama }}</td>
                            <td class="mono">{{ $srt->tanggal_terbit?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td>
                                @if ($srt->isKedaluwarsa())
                                    <span class="status-exp">Kedaluwarsa</span>
                                @else
                                    <span class="status-ok">Aktif</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @if ($mahasiswa->portofolios->isNotEmpty())
        <div class="section">
            <h2 class="section-title">Portofolio Karya ({{ $mahasiswa->portofolios->count() }})</h2>
            @foreach ($mahasiswa->portofolios as $porto)
                <div class="porto-card">
                    <table class="porto-head">
                        <tr>
                            <td class="item-title">{{ $porto->judul }}</td>
                            <td style="text-align: right; width: 46px;" class="mono muted">{{ $porto->tahun }}</td>
                        </tr>
                    </table>
                    <div style="font-size: 8.2pt; color: #3E5263; margin-top: 3px;">{{ $porto->deskripsi }}</div>
                    <div class="porto-tech">
                        <strong>Teknologi:</strong> {{ $porto->teknologi }}
                        @if ($porto->tautan_demo)
                            &nbsp;|&nbsp; <strong>Demo:</strong> <span class="mono">{{ $porto->tautan_demo }}</span>
                        @endif
                        @if ($porto->tautan_repo)
                            &nbsp;|&nbsp; <strong>Repo:</strong> <span class="mono">{{ $porto->tautan_repo }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="section">
        <table class="two-col">
            <tr>
                <td style="width: 42%; padding-right: 12px;">
                    <h2 class="section-title">Keahlian ({{ $mahasiswa->keahlians->count() }})</h2>
                    @if ($mahasiswa->keahlians->isEmpty())
                        <div class="muted" style="font-size: 8.2pt;">Belum ada keahlian tercatat.</div>
                    @else
                        @foreach ($mahasiswa->keahlians as $skill)
                            <div class="skill-row">
                                <table class="skill-table">
                                    <tr>
                                        <td class="item-title">{{ $skill->nama_keahlian }}</td>
                                        <td style="text-align: right; width: 72px;">
                                            <span class="skill-badge">{{ $skill->tingkat }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        @endforeach
                    @endif
                </td>
                <td style="width: 58%; padding-left: 12px;">
                    <h2 class="section-title">Pengalaman &amp; Pencapaian ({{ $mahasiswa->pengalamans->count() }})</h2>
                    @if ($mahasiswa->pengalamans->isEmpty())
                        <div class="muted" style="font-size: 8.2pt;">Belum ada riwayat pengalaman.</div>
                    @else
                        @foreach ($mahasiswa->pengalamans as $exp)
                            <div class="exp-item">
                                <div class="item-title">{{ $exp->judul_posisi }} <span class="muted" style="font-weight: normal;">({{ $exp->jenis }})</span></div>
                                <div class="item-sub">{{ $exp->organisasi }} · <span class="mono">{{ $exp->rentangPeriode() }}</span></div>
                                @if ($exp->deskripsi)
                                    <div style="font-size: 7.8pt; color: #3E5263; margin-top: 2px;">{{ $exp->deskripsi }}</div>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </td>
            </tr>
        </table>
    </div>

    @if (! empty($daftarSosmed))
        <div class="section" style="page-break-inside: avoid;">
            <h2 class="section-title">Tautan &amp; Media Sosial</h2>
            <div class="social-box">
                @foreach ($daftarSosmed as $sm)
                    <div class="social-item">
                        <strong>{{ $sm['label'] }}:</strong> <span class="mono">{{ $sm['url'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</body>
</html>
