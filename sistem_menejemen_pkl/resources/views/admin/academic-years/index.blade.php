<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tahun Ajaran</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, sans-serif; background:#f7fafc; margin:0; }
        .header { background:#111827; color:white; padding:16px 24px; display:flex; justify-content:space-between; align-items:center; }
        .btn { padding:8px 12px; border-radius:8px; border:1px solid transparent; text-decoration:none; font-weight:600; }
        .btn-primary { background:#4f46e5; color:white; }
        .btn-secondary { background:white; color:#111827; border-color:#e5e7eb; }
        .btn-danger { background:#ef4444; color:white; border-color:#ef4444; }
        .container { max-width:900px; margin:28px auto; background:white; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; }
        th { color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; font-size:13px;}
        .badge { padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700; background:#dcfce7; color:#166534; }
        form.inline { display:inline; }
    </style>
</head>
<body>
    <div class="header">
        <strong>Tahun Ajaran</strong>
        <div>
            <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="btn btn-primary" href="{{ route('admin.academic-years.create') }}">Tambah</a>
        </div>
    </div>

    <div class="container">
        <div style="overflow:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($years as $year)
                        <tr>
                            <td>{{ $year->name }}</td>
                            <td>{{ $year->start_date?->format('d/m/Y') }} - {{ $year->end_date?->format('d/m/Y') }}</td>
                            <td>
                                @if($year->is_active)
                                    <span class="badge">Aktif</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <a class="btn btn-secondary" href="{{ route('admin.academic-years.edit', $year) }}">Edit</a>
                                <form class="inline" method="POST" action="{{ route('admin.academic-years.destroy', $year) }}" onsubmit="return confirm('Hapus data?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:12px;">{{ $years->links() }}</div>
    </div>
</body>
</html>

