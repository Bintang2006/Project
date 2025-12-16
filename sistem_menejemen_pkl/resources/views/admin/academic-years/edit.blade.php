<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tahun Ajaran</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, sans-serif; background:#f7fafc; margin:0; }
        .container { max-width:600px; margin:32px auto; background:white; padding:20px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        .form-group { margin-bottom:14px; }
        label { display:block; font-weight:600; margin-bottom:6px; color:#374151; }
        input { width:100%; padding:10px; border:1px solid #e5e7eb; border-radius:8px; }
        .actions { display:flex; gap:10px; margin-top:12px; }
        .btn { padding:10px 14px; border-radius:8px; border:1px solid transparent; font-weight:600; cursor:pointer; }
        .btn-primary { background:#4f46e5; color:white; }
        .btn-secondary { background:white; border-color:#e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Tahun Ajaran</h2>
        <form method="POST" action="{{ route('admin.academic-years.update', $year) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name', $year->name) }}" required>
            </div>
            <div class="form-group">
                <label>Mulai</label>
                <input type="date" name="start_date" value="{{ old('start_date', $year->start_date?->format('Y-m-d')) }}">
            </div>
            <div class="form-group">
                <label>Selesai</label>
                <input type="date" name="end_date" value="{{ old('end_date', $year->end_date?->format('Y-m-d')) }}">
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $year->is_active))> Jadikan aktif
                </label>
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a class="btn btn-secondary" href="{{ route('admin.academic-years.index') }}">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>

