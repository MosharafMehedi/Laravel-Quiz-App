<?php

namespace App\Console\Commands;

use App\Models\ImportSource;
use App\Services\ApiImportService;
use Illuminate\Console\Command;

class RunImport extends Command
{
    protected $signature = 'import:run
                            {--source= : Import a specific source ID}
                            {--dry-run : Preview only, do not save}';

    protected $description = 'Run external API import for one or all active sources';

    public function handle(ApiImportService $service): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $sourceId = $this->option('source');

        $sources = $sourceId
            ? ImportSource::where('id', $sourceId)->get()
            : ImportSource::active()->get();

        if ($sources->isEmpty()) {
            $this->warn('No active import sources found.');
            return self::SUCCESS;
        }

        foreach ($sources as $source) {
            $this->info("▶ Importing from: {$source->name} ({$source->fullUrl()})" . ($dryRun ? ' [DRY RUN]' : ''));

            $log = $service->run($source, 'schedule', null, $dryRun);

            if ($log->status === 'success') {
                $this->info("  ✔ Categories: {$log->categories_created} new, {$log->categories_skipped} skipped");
                $this->info("  ✔ Levels: {$log->levels_created} new, {$log->levels_skipped} skipped");
                $this->info("  ✔ Questions: {$log->questions_created} new, {$log->questions_skipped} skipped");
            } else {
                $this->error("  ✖ Failed: {$log->error_message}");
            }
        }

        return self::SUCCESS;
    }
}