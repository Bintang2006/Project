<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserImportService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UserImportController extends Controller
{
    public function create()
    {
        return view('admin.users.import');
    }

    public function preview(Request $request, UserImportService $service)
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,xlsx', 'max:10240'],
        ]);

        try {
            $rows = $service->parseAndValidate($data['file']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        $request->session()->put('import_rows', $rows);

        return view('admin.users.import-preview', [
            'rows' => $rows,
        ]);
    }

    public function import(Request $request, UserImportService $service)
    {
        $rows = $request->session()->get('import_rows', []);

        if (empty($rows)) {
            return redirect()->route('admin.users.import.create')->withErrors([
                'file' => 'Tidak ada data yang divalidasi. Silakan unggah ulang file.',
            ]);
        }

        $count = $service->import($request, $rows);

        $request->session()->forget('import_rows');

        return redirect()->route('admin.users.index')->with('status', "{$count} user berhasil diimport.");
    }
}

