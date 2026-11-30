<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImportSource;
use App\Services\ApiImportService;
use Illuminate\Http\Request;

class ImportSourceController extends Controller
{
    public function index()
    {
        $sources = ImportSource::orderByDesc('id')->paginate(15);
        return view('admin.import_sources.index', compact('sources'));
    }

    public function create()
    {
        return view('admin.import_sources.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'base_url' => 'required|url|max:255',
            'endpoint' => 'required|string|max:255',
            'method' => 'required|in:GET,POST',
            'api_key' => 'nullable|string|max:1000',
            'extra_headers' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $extraHeaders = null;
        if (!empty($validated['extra_headers'])) {
            $decoded = json_decode($validated['extra_headers'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withInput()->withErrors(['extra_headers' => 'Invalid JSON format.']);
            }
            $extraHeaders = $decoded;
        }

        ImportSource::create([
            'name' => $validated['name'],
            'base_url' => $validated['base_url'],
            'endpoint' => $validated['endpoint'],
            'method' => $validated['method'],
            'api_key' => $validated['api_key'] ?: null,
            'extra_headers' => $extraHeaders,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.import-sources.index')
            ->with('success', 'Import source created.');
    }

    public function edit(ImportSource $importSource)
    {
        return view('admin.import_sources.edit', compact('importSource'));
    }

    public function update(Request $request, ImportSource $importSource)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'base_url' => 'required|url|max:255',
            'endpoint' => 'required|string|max:255',
            'method' => 'required|in:GET,POST',
            'api_key' => 'nullable|string|max:1000',
            'extra_headers' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $extraHeaders = null;
        if (!empty($validated['extra_headers'])) {
            $decoded = json_decode($validated['extra_headers'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withInput()->withErrors(['extra_headers' => 'Invalid JSON format.']);
            }
            $extraHeaders = $decoded;
        }

        $importSource->update([
            'name' => $validated['name'],
            'base_url' => $validated['base_url'],
            'endpoint' => $validated['endpoint'],
            'method' => $validated['method'],
            // Empty string হলে পুরনো key টি রাখব
            'api_key' => $validated['api_key'] ?: $importSource->api_key,
            'extra_headers' => $extraHeaders,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.import-sources.index')
            ->with('success', 'Import source updated.');
    }

    public function destroy(ImportSource $importSource)
    {
        $importSource->delete();
        return redirect()->route('admin.import-sources.index')
            ->with('success', 'Import source deleted.');
    }

    public function run(Request $request, ImportSource $importSource, ApiImportService $service)
    {
        $dryRun = $request->boolean('dry_run');

        $log = $service->run($importSource, 'manual', auth()->id(), $dryRun);

        $msg = $dryRun ? 'Dry run completed.' : 'Import completed.';

        if ($log->status === 'success') {
            $msg .= " Categories: {$log->categories_created} new / {$log->categories_skipped} skipped; "
                . "Levels: {$log->levels_created} new / {$log->levels_skipped} skipped; "
                . "Questions: {$log->questions_created} new / {$log->questions_skipped} skipped.";
            return redirect()->route('admin.import-logs.show', $log)->with('success', $msg);
        }

        return redirect()->route('admin.import-logs.show', $log)
            ->with('error', 'Import failed: ' . $log->error_message);
    }
}