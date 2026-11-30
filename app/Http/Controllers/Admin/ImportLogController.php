<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImportLog;
use App\Models\ImportSource;
use Illuminate\Http\Request;

class ImportLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ImportLog::with('source', 'user');

        if ($request->filled('source_id')) {
            $query->where('import_source_id', $request->source_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $logs = $query->orderByDesc('id')->paginate(20)->withQueryString();
        $sources = ImportSource::orderBy('name')->get();

        return view('admin.import_logs.index', compact('logs', 'sources'));
    }

    public function show(ImportLog $importLog)
    {
        $importLog->load('source', 'user');
        return view('admin.import_logs.show', compact('importLog'));
    }
}