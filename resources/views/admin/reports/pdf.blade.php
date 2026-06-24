<!DOCTYPE html><html><head><meta charset="utf-8">
<style>body{font-family:DejaVu Sans,sans-serif;font-size:11px;}table{width:100%;border-collapse:collapse;}th,td{border:1px solid #999;padding:5px;}th{background:#eef;}</style></head><body>
<h3>Laporan {{ ucfirst($type) }} — {{ config('app.name') }}</h3>
<p>Dicetak: {{ now()->format('d M Y H:i') }}</p>
<table><thead><tr><th>#</th><th>Referensi</th><th>Detail</th><th>Nilai/Jumlah</th></tr></thead><tbody>
@foreach ($rows as $i => $r)
<tr><td>{{ $i+1 }}</td>
<td>{{ $r->user->name ?? '-' }}</td>
<td>{{ $r->quiz->title ?? $r->session->title ?? $r->gateway ?? '-' }}</td>
<td>{{ $r->score ?? $r->status ?? $r->amount ?? '-' }}</td></tr>
@endforeach
</tbody></table></body></html>
