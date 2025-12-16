<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Reader\Csv as CsvReader;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;

class UserImportService
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {
    }

    /**
     * Parse CSV/XLSX file and return sanitized rows.
     *
     * @return array<int, array{nis:string,full_name:string,email:?string}>
     */
    public function parseAndValidate(UploadedFile $file): array
    {
        $rows = $this->readSpreadsheet($file);

        if (empty($rows)) {
            throw ValidationException::withMessages([
                'file' => 'File kosong atau tidak dapat dibaca.',
            ]);
        }

        $normalized = [];
        $errors = [];
        $seenNis = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2; // header at line 1

            $nis = trim((string) Arr::get($row, 'nis', ''));
            $name = trim((string) Arr::get($row, 'nama_lengkap', ''));
            $email = trim((string) Arr::get($row, 'email', ''));

            $validator = Validator::make(
                [
                    'nis' => $nis,
                    'full_name' => $name,
                    'email' => $email !== '' ? $email : null,
                ],
                [
                    'nis' => ['required', 'string', 'max:20', 'unique:users,nis'],
                    'full_name' => ['required', 'string', 'max:255'],
                    'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
                ]
            );

            if ($validator->fails()) {
                $errors[$line] = $validator->errors()->all();
                continue;
            }

            if (in_array($nis, $seenNis, true)) {
                $errors[$line][] = 'NIS duplikat di dalam file.';
                continue;
            }

            $seenNis[] = $nis;
            $normalized[] = [
                'nis' => $nis,
                'full_name' => $name,
                'email' => $email !== '' ? $email : null,
            ];
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages([
                'file' => 'Validasi gagal. Periksa baris yang bermasalah.',
                'rows' => $errors,
            ]);
        }

        return $normalized;
    }

    public function import(Request $request, array $rows): int
    {
        return DB::transaction(function () use ($request, $rows) {
            foreach ($rows as $row) {
                $user = User::create([
                    'nis' => $row['nis'],
                    'full_name' => $row['full_name'],
                    'email' => $row['email'] ?? null,
                    'password' => Hash::make($row['nis']),
                    'role' => 'user',
                    'is_active' => true,
                ]);

                $this->auditLogService->log($request, 'user.import', User::class, $user->nis, [
                    'email' => $user->email,
                ]);
            }

            return count($rows);
        });
    }

    /**
     * @return array<int, array<string, string|null>>
     */
    private function readSpreadsheet(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $reader = match ($extension) {
            'csv' => tap(new CsvReader(), function (CsvReader $reader) {
                $reader->setDelimiter(',');
                $reader->setEnclosure('"');
                $reader->setSheetIndex(0);
            }),
            'xlsx' => new XlsxReader(),
            default => null,
        };

        if (!$reader) {
            throw ValidationException::withMessages([
                'file' => 'Format file tidak didukung. Gunakan CSV atau XLSX.',
            ]);
        }

        $spreadsheet = $reader->load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        if (count($sheet) < 2) {
            return [];
        }

        $headerRow = array_map(fn ($value) => strtolower(str_replace(' ', '_', trim((string) $value))), array_shift($sheet));
        $rows = [];

        foreach ($sheet as $row) {
            $rows[] = [
                'nis' => $row[array_search('nis', $headerRow, true) !== false ? array_search('nis', $headerRow, true) : 'A'] ?? null,
                'nama_lengkap' => $row[array_search('nama_lengkap', $headerRow, true) !== false ? array_search('nama_lengkap', $headerRow, true) : 'B'] ?? null,
                'email' => $row[array_search('email', $headerRow, true) !== false ? array_search('email', $headerRow, true) : 'C'] ?? null,
            ];
        }

        return $rows;
    }
}

