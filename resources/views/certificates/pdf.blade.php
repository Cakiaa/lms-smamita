<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DejaVu Sans', Arial, sans-serif; background: #fff; color: #1a1a2e; }

.page {
    width: 100%; height: 100%;
    position: relative;
    padding: 40px 60px;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    text-align: center;
    border: 16px solid #1B3D8C;
    min-height: 540px;
}
.inner-border {
    position: absolute; inset: 10px;
    border: 3px solid #F97316;
    pointer-events: none;
}

.logo-box {
    width: 70px; height: 70px;
    background: #1B3D8C; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 22px; font-weight: 900;
    margin: 0 auto 12px;
}
.school-name { font-size: 14px; font-weight: 700; color: #1B3D8C; letter-spacing: .5px; }
.school-sub  { font-size: 9px; color: #555; margin-bottom: 20px; }

.cert-label {
    font-size: 11px; letter-spacing: 4px; text-transform: uppercase;
    color: #F97316; font-weight: 700; margin-bottom: 6px;
}
.cert-title {
    font-size: 28px; font-weight: 900; color: #1B3D8C;
    margin-bottom: 6px; letter-spacing: -1px;
}
.cert-sub { font-size: 11px; color: #555; margin-bottom: 24px; }

.divider { width: 80px; height: 3px; background: #F97316; margin: 0 auto 20px; border-radius: 2px; }

.recipient-label { font-size: 10px; color: #888; text-transform: uppercase; letter-spacing: 2px; }
.recipient-name {
    font-size: 26px; font-weight: 900; color: #1B3D8C;
    border-bottom: 2px solid #F97316; display: inline-block;
    padding-bottom: 4px; margin: 6px 0 16px;
}

.course-label { font-size: 10px; color: #888; }
.course-name  { font-size: 15px; font-weight: 700; color: #1a1a2e; margin: 4px 0 8px; }

.score-box {
    display: inline-block; background: #1B3D8C; color: #fff;
    padding: 6px 20px; border-radius: 20px;
    font-size: 13px; font-weight: 700; margin-bottom: 24px;
}

.sig-row { display: flex; justify-content: space-between; width: 100%; margin-top: 24px; }
.sig-box { text-align: center; width: 160px; }
.sig-line { margin-top: 50px; border-top: 1px solid #333; padding-top: 4px; font-size: 9px; }

.footer-row {
    display: flex; justify-content: space-between; align-items: center;
    width: 100%; margin-top: 20px; padding-top: 10px;
    border-top: 1px solid #e5e7eb;
    font-size: 8px; color: #888;
}
</style>
</head>
<body>
<div class="page">
    <div class="inner-border"></div>

    <div class="logo-box">SMA</div>
    <div class="school-name">SMA Muhammadiyah 1 Taman (SMAMITA)</div>
    <div class="school-sub">Jl. Raya Taman, Sidoarjo, Jawa Timur &nbsp;·&nbsp; smamita.sch.id</div>

    <div class="cert-label">Certificate of Completion</div>
    <div class="cert-title">Sertifikat Kelulusan</div>
    <div class="cert-sub">Diberikan kepada yang tersebut di bawah ini atas keberhasilan menyelesaikan kursus</div>
    <div class="divider"></div>

    <div class="recipient-label">Nama Peserta</div>
    <div class="recipient-name">{{ $cert->user->name }}</div>

    <div class="course-label">telah berhasil menyelesaikan kursus</div>
    <div class="course-name">{{ $cert->course?->title ?? 'Program Pembelajaran' }}</div>

    @if($cert->final_score !== null)
    <div class="score-box">Nilai Akhir: {{ number_format($cert->final_score, 0) }}</div>
    @endif

    <div class="sig-row">
        <div class="sig-box">
            <div style="font-size:9px;color:#555;">Taman, {{ $cert->issued_at?->translatedFormat('d F Y') }}</div>
            <div class="sig-line">Kepala Sekolah</div>
        </div>
        <div style="text-align:center;font-size:8px;color:#888;">
            <div style="font-size:9px;font-weight:700;color:#1B3D8C;">No: {{ $cert->certificate_number }}</div>
            <div>Kode: {{ $cert->verification_code }}</div>
        </div>
        <div class="sig-box">
            <div style="font-size:9px;color:#555;">&nbsp;</div>
            <div class="sig-line">Wali Kelas</div>
        </div>
    </div>

    <div class="footer-row">
        <span>Dokumen ini sah tanpa tanda tangan basah</span>
        <span>Verifikasi: {{ url('/sertifikat/verifikasi/'.$cert->verification_code) }}</span>
    </div>
</div>
</body>
</html>
