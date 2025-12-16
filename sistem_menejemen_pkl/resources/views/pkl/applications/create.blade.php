<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan PKL</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, sans-serif; background:#f7fafc; margin:0; }
        .container { max-width:760px; margin:32px auto; background:white; padding:20px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        .form-group { margin-bottom:14px; }
        label { display:block; font-weight:600; margin-bottom:6px; color:#374151; }
        select, input, textarea { width:100%; padding:10px; border:1px solid #e5e7eb; border-radius:8px; }
        .actions { display:flex; gap:10px; margin-top:12px; }
        .btn { padding:10px 14px; border-radius:8px; border:1px solid transparent; font-weight:600; cursor:pointer; }
        .btn-primary { background:#4f46e5; color:white; }
        .btn-secondary { background:white; border-color:#e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Ajukan PKL</h2>
        @if($errors->any())
            <div style="color:#b91c1c; margin-bottom:10px;">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('pkl.applications.store') }}">
            @csrf
            <div class="form-group">
                <label>Perusahaan Tujuan</label>
                <select name="company_id" required>
                    <option value="">Pilih Perusahaan</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Guru Pembimbing</label>
                <select name="mentor_id" required>
                    <option value="">Pilih Guru</option>
                    @foreach($mentors as $mentor)
                        <option value="{{ $mentor->id }}" @selected(old('mentor_id') == $mentor->id)>{{ $mentor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Tahun Ajaran</label>
                <select name="academic_year_id" required>
                    <option value="">Pilih Tahun Ajaran</option>
                    @foreach($years as $year)
                        <option value="{{ $year->id }}" @selected(old('academic_year_id') == $year->id)>{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                <div>
                    <label>Periode Mulai</label>
                    <input type="date" name="period_start" value="{{ old('period_start') }}" required>
                </div>
                <div>
                    <label>Periode Selesai</label>
                    <input type="date" name="period_end" value="{{ old('period_end') }}" required>
                </div>
            </div>
            <div class="form-group">
                <label>Catatan</label>
                <textarea name="notes" rows="3">{{ old('notes') }}</textarea>
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                <a class="btn btn-secondary" href="{{ route('pkl.applications.index') }}">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>

