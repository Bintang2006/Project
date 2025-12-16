<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail PKL</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, sans-serif; background:#f7fafc; margin:0; }
        .header { background:#111827; color:white; padding:16px 24px; display:flex; justify-content:space-between; align-items:center; }
        .container { max-width:1100px; margin:28px auto; background:white; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        .section { margin-bottom:18px; }
        .badge { padding:4px 10px; border-radius:999px; background:#e0f2fe; color:#0369a1; font-size:12px; font-weight:700; text-transform:uppercase; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:8px; border-bottom:1px solid #e5e7eb; text-align:left; font-size:14px; }
        th { color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; font-size:12px;}
        input, textarea, select { width:100%; padding:10px; border:1px solid #e5e7eb; border-radius:8px; }
        .btn { padding:10px 14px; border-radius:8px; border:1px solid transparent; font-weight:600; cursor:pointer; }
        .btn-primary { background:#4f46e5; color:white; }
        .btn-secondary { background:white; border-color:#e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <strong>Detail PKL</strong>
        <a class="btn btn-secondary" href="{{ route('admin.pkl.index') }}">Kembali</a>
    </div>

    <div class="container">
        <div class="section">
            <h3>Informasi Pengajuan</h3>
            <p><strong>Siswa:</strong> {{ $application->user->full_name }} ({{ $application->user->nis }})</p>
            <p><strong>Perusahaan:</strong> {{ $application->company->name }}</p>
            <p><strong>Guru Pembimbing:</strong> {{ $application->mentor->name }}</p>
            <p><strong>Tahun Ajaran:</strong> {{ $application->academicYear->name }}</p>
            <p><strong>Periode:</strong> {{ $application->period_start->format('d/m/Y') }} - {{ $application->period_end->format('d/m/Y') }}</p>
            <p><strong>Status:</strong> <span class="badge">{{ $application->status }}</span></p>
            <p><strong>Catatan:</strong> {{ $application->notes ?? '-' }}</p>
        </div>

        <div class="section">
            <h3>Ubah Status</h3>
            <form method="POST" action="{{ route('admin.pkl.status', $application) }}" style="display:grid; grid-template-columns:1fr 1fr auto; gap:8px; align-items:end;">
                @csrf
                @method('PUT')
                <div>
                    <label>Status</label>
                    <select name="status">
                        @foreach(['submitted','reviewed','approved','rejected','ongoing','completed'] as $state)
                            <option value="{{ $state }}" @selected($application->status === $state)>{{ ucfirst($state) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Catatan</label>
                    <input type="text" name="notes" value="{{ old('notes', $application->notes) }}">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>

        <div class="section">
            <h3>Jurnal Harian</h3>
            <div style="overflow:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($application->journals as $journal)
                            <tr>
                                <td>{{ $journal->log_date->format('d/m/Y') }}</td>
                                <td>{{ $journal->activity }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2">Belum ada jurnal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <h3>Penilaian</h3>
            <form method="POST" action="{{ route('admin.pkl.assessment', $application) }}" style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                @csrf
                <div>
                    <label>Nama Penilai</label>
                    <input type="text" name="assessor_name" value="{{ old('assessor_name', $application->assessment->assessor_name ?? $application->mentor->name) }}" required>
                </div>
                <div>
                    <label>Peran Penilai</label>
                    <input type="text" name="assessor_role" value="{{ old('assessor_role', $application->assessment->assessor_role ?? 'guru_pembimbing') }}">
                </div>
                <div>
                    <label>Nilai (0-100)</label>
                    <input type="number" min="0" max="100" name="score" value="{{ old('score', $application->assessment->score ?? '') }}" required>
                </div>
                <div>
                    <label>Tanggal Penilaian</label>
                    <input type="date" name="assessed_at" value="{{ old('assessed_at', optional($application->assessment?->assessed_at)->format('Y-m-d')) }}">
                </div>
                <div style="grid-column: span 2;">
                    <label>Catatan</label>
                    <textarea name="notes" rows="3">{{ old('notes', $application->assessment->notes ?? '') }}</textarea>
                </div>
                <div style="grid-column: span 2;">
                    <button type="submit" class="btn btn-primary">Simpan Penilaian</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

