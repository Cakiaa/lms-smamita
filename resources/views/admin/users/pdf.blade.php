<!DOCTYPE html><html><head><meta charset="utf-8">
<style>body{font-family:DejaVu Sans,sans-serif;font-size:11px;}table{width:100%;border-collapse:collapse;}th,td{border:1px solid #999;padding:5px;text-align:left;}th{background:#eef;}</style>
</head><body>
<h3>Daftar Pengguna — {{ config('app.name') }}</h3>
<p>Dicetak: {{ now()->format('d M Y H:i') }}</p>
<table><thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th></tr></thead>
<tbody>
@foreach ($users as $i => $u)
<tr><td>{{ $i+1 }}</td><td>{{ $u->name }}</td><td>{{ $u->email }}</td>
<td>{{ $u->roles->pluck('display_name')->implode(', ') }}</td><td>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</td></tr>
@endforeach
</tbody></table>
</body></html>
