<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #1a1a2e; line-height: 1.5; }

/* Kop surat */
.header { border-bottom: 3px solid #1B3D8C; padding-bottom: 10px; margin-bottom: 14px; }
.header-inner { display: flex; align-items: center; gap: 12px; }
.logo-box { width: 70px; height: 70px; background: #1B3D8C; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 22px; font-weight: 900; flex-shrink: 0; }
.school-name { font-size: 16px; font-weight: 700; color: #1B3D8C; }
.school-sub  { font-size: 10px; color: #555; }
.rapor-title { text-align: center; font-size: 14px; font-weight: 700;
               text-transform: uppercase; letter-spacing: 1px; margin-bottom: 14px;
               color: #1B3D8C; border: 2px solid #1B3D8C; padding: 6px; border-radius: 4px; }

/* Identitas siswa */
.identity-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
.identity-table td { padding: 3px 6px; font-size: 10.5px; }
.identity-table td:first-child { width: 120px; color: #555; }
.identity-table td:nth-child(2) { width: 12px; text-align: center; }
.identity-table td:nth-child(3) { font-weight: 600; }

/* Section header */
.section-header { background: #1B3D8C; color: #fff; padding: 5px 8px;
                  font-weight: 700; font-size: 10.5px; margin-bottom: 0;
                  border-radius: 4px 4px 0 0; }
.section-header.orange { background: #F97316; }
.section-header.green  { background: #16a34a; }
.section-header.teal   { background: #0891b2; }
.section-header.purple { background: #7c3aed; }
.section-header.red    { background: #EA580C; }

/* Data table */
.data-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 10px; }
.data-table th { background: #f0f4ff; padding: 4px 6px; text-align: left;
                 border: 1px solid #dde3f0; }
.data-table td { padding: 4px 6px; border: 1px solid #dde3f0; }
.data-table .avg-row td { background: #1B3D8C10; font-weight: 700; }
.text-center { text-align: center; }
.text-right  { text-align: right; }

/* Kehadiran boxes */
.attendance-row { display: flex; gap: 6px; margin-bottom: 14px; flex-wrap: wrap; }
.att-box { flex: 1; min-width: 60px; text-align: center; border-radius: 6px;
           padding: 6px 4px; border: 1.5px solid; }
.att-num  { font-size: 16px; font-weight: 700; }
.att-lbl  { font-size: 8.5px; }

/* Ekskul grid */
.ekskul-grid { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
.ekskul-item { border: 1.5px solid #7c3aed; border-radius: 6px; padding: 6px 10px;
               text-align: center; min-width: 100px; }

/* Mengaji grid */
.mengaji-grid { display: flex; gap: 8px; margin-bottom: 14px; flex-wrap: wrap; }
.mengaji-item { flex: 1; border: 1.5px solid #0891b2; border-radius: 6px; padding: 8px;
                text-align: center; }

/* Progress bar */
.prog-bar-wrap { background: #e5e7eb; border-radius: 99px; height: 10px; margin-bottom: 3px; }
.prog-bar { height: 10px; border-radius: 99px; }

/* Signature */
.signature { margin-top: 24px; }
.sig-row { display: flex; justify-content: space-between; }
.sig-box { text-align: center; width: 160px; }
.sig-line { margin-top: 56px; border-top: 1px solid #333; padding-top: 4px; font-size: 10px; }

/* Two-column layout */
.two-col { display: flex; gap: 10px; }
.two-col > div { flex: 1; }
</style>
</head>
<body>

{{-- Kop Surat --}}
<div class="header">
    <div class="header-inner">
        <div class="logo-box">SMA</div>
        <div>
            <div class="school-name">SMA Muhammadiyah 1 Taman (SMAMITA)</div>
            <div class="school-sub">Jl. Raya Taman, Sidoarjo, Jawa Timur &nbsp;·&nbsp; smamita.sch.id</div>
        </div>
    </div>
</div>

<div class="rapor-title">
    Laporan Hasil Belajar Siswa — Semester {{ $semester }} — TA {{ $academicYear }}
</div>

{{-- Identitas --}}
<table class="identity-table">
    <tr><td>Nama Siswa</td><td>:</td><td>{{ $student->name }}</td></tr>
    <tr><td>NIS</td><td>:</td><td>{{ $student->nis_nip ?? '-' }}</td></tr>
    <tr><td>Kelas</td><td>:</td><td>{{ $classroom?->name ?? '-' }}</td></tr>
    <tr><td>Semester</td><td>:</td><td>{{ $semester === 1 ? 'Ganjil (1)' : 'Genap (2)' }}</td></tr>
    <tr><td>Tahun Ajaran</td><td>:</td><td>{{ $academicYear }}</td></tr>
</table>

<div class="two-col">

{{-- ── Nilai Tugas ── --}}
<div>
<div class="section-header">Nilai Tugas / LKPD</div>
<table class="data-table">
    <thead><tr><th>Tugas</th><th class="text-center">Nilai</th></tr></thead>
    <tbody>
    @forelse($submissions->take(10) as $sub)
    <tr>
        <td>{{ \Illuminate\Support\Str::limit($sub->assignment?->title, 35) }}</td>
        <td class="text-center" style="color:{{ $sub->score >= 75 ? '#16a34a' : '#dc2626' }};font-weight:700;">
            {{ number_format($sub->score, 0) }}
        </td>
    </tr>
    @empty
    <tr><td colspan="2" class="text-center" style="color:#888;">Belum ada data</td></tr>
    @endforelse
    @if($submissions->isNotEmpty())
    <tr class="avg-row">
        <td>Rata-rata</td>
        <td class="text-center" style="color:#1B3D8C;">{{ $avgTugas ?? '—' }}</td>
    </tr>
    @endif
    </tbody>
</table>
</div>

{{-- ── Nilai Ujian ── --}}
<div>
<div class="section-header orange">Nilai Ujian</div>
<table class="data-table">
    <thead><tr><th>Ujian</th><th class="text-center">Nilai</th><th class="text-center">KKM</th></tr></thead>
    <tbody>
    @forelse($attempts->take(10) as $attempt)
    <tr>
        <td>{{ \Illuminate\Support\Str::limit($attempt->quiz?->title, 28) }}</td>
        <td class="text-center" style="color:{{ $attempt->score >= ($attempt->quiz?->passing_score ?? 60) ? '#16a34a' : '#dc2626' }};font-weight:700;">
            {{ number_format($attempt->score, 0) }}
        </td>
        <td class="text-center" style="color:#888;">{{ (int)($attempt->quiz?->passing_score ?? 60) }}</td>
    </tr>
    @empty
    <tr><td colspan="3" class="text-center" style="color:#888;">Belum ada data</td></tr>
    @endforelse
    @if($attempts->isNotEmpty())
    <tr class="avg-row">
        <td colspan="2">Rata-rata</td>
        <td class="text-center" style="color:#F97316;">{{ $avgUjian ?? '—' }}</td>
    </tr>
    @endif
    </tbody>
</table>
</div>
</div>{{-- end two-col --}}

{{-- ── Absensi ── --}}
<div class="section-header green">Rekap Kehadiran</div>
<div class="attendance-row" style="margin-top:6px;">
    @php
    $attCfg = [
        'present'=>['Hadir','#16a34a'],'late'=>['Terlambat','#F97316'],
        'absent'=>['Tidak Hadir','#dc2626'],'sick'=>['Sakit','#7c3aed'],'excused'=>['Izin','#0891b2'],
    ];
    @endphp
    @foreach($attCfg as $key => [$lbl, $color])
    <div class="att-box" style="border-color:{{ $color }}40;background:{{ $color }}10;">
        <div class="att-num" style="color:{{ $color }};">{{ $attendance[$key] }}</div>
        <div class="att-lbl" style="color:{{ $color }};">{{ $lbl }}</div>
    </div>
    @endforeach
    <div class="att-box" style="border-color:#1B3D8C40;background:#1B3D8C10;">
        <div class="att-num" style="color:#1B3D8C;">{{ $attendancePct }}%</div>
        <div class="att-lbl" style="color:#1B3D8C;">Kehadiran</div>
    </div>
</div>

<div class="two-col">
{{-- ── Mengaji ── --}}
<div>
<div class="section-header teal">Progres Mengaji</div>
<div class="mengaji-grid" style="margin-top:6px;">
@php $mengajiLabels = ['iqra'=>'Iqra','tahsin'=>'Tahsin','tahfidz'=>'Tahfidz']; @endphp
@foreach($mengajiLabels as $cat => $catLabel)
@if($m = $mengaji->get($cat))
<div class="mengaji-item">
    <div style="font-weight:700;color:#0891b2;font-size:13px;">{{ $m->nilai }}</div>
    <div style="font-size:9px;color:#0891b2;font-weight:600;">{{ $catLabel }}</div>
    <div style="font-size:8.5px;color:#555;margin-top:2px;">{{ \Illuminate\Support\Str::limit($m->pencapaian, 20) }}</div>
</div>
@else
<div class="mengaji-item" style="border-color:#ccc;">
    <div style="color:#ccc;font-size:13px;">—</div>
    <div style="font-size:9px;color:#aaa;">{{ $catLabel }}</div>
</div>
@endif
@endforeach
</div>
</div>

{{-- ── Ekskul ── --}}
<div>
<div class="section-header purple">Ekstrakulikuler</div>
@if($ekskul->isEmpty())
<div style="color:#888;font-size:10px;padding:10px 0;">Belum ada nilai ekskul.</div>
@else
<div class="ekskul-grid" style="margin-top:6px;">
@foreach($ekskul as $e)
<div class="ekskul-item">
    <div style="font-weight:700;color:#7c3aed;font-size:14px;">{{ $e->score }}</div>
    <div style="font-size:9px;font-weight:600;color:#7c3aed;">{{ $e->predikat() }}</div>
    <div style="font-size:8.5px;color:#555;margin-top:2px;">{{ \Illuminate\Support\Str::limit($e->extracurricular?->name, 18) }}</div>
</div>
@endforeach
</div>
@endif
</div>
</div>{{-- end two-col --}}

{{-- ── Prestasi ── --}}
@if($prestasi->isNotEmpty())
<div class="section-header red">Prestasi</div>
<table class="data-table">
    <thead><tr><th>Prestasi / Lomba</th><th class="text-center">Peringkat</th><th class="text-center">Tanggal</th></tr></thead>
    <tbody>
    @foreach($prestasi as $p)
    <tr>
        <td>{{ \Illuminate\Support\Str::limit($p->title, 40) }}</td>
        <td class="text-center" style="color:#F97316;font-weight:700;">{{ $p->peringkat ?? '—' }}</td>
        <td class="text-center">{{ $p->event_date->format('d/m/Y') }}</td>
    </tr>
    @endforeach
    </tbody>
</table>
@endif

{{-- Tanda tangan --}}
<div class="signature">
    <div class="sig-row">
        <div class="sig-box">
            <div style="font-size:10px;">Mengetahui,</div>
            <div style="font-size:10px;">Orang Tua / Wali</div>
            <div class="sig-line">( _________________________ )</div>
        </div>
        <div class="sig-box" style="text-align:center;">
            <div style="font-size:10px;">Taman, {{ now()->translatedFormat('d F Y') }}</div>
            <div style="font-size:10px;">Wali Kelas</div>
            <div class="sig-line">( _________________________ )</div>
        </div>
        <div class="sig-box" style="text-align:center;">
            <div style="font-size:10px;">&nbsp;</div>
            <div style="font-size:10px;">Kepala Sekolah</div>
            <div class="sig-line">( _________________________ )</div>
        </div>
    </div>
</div>

</body>
</html>
