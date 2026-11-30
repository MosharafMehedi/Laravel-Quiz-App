<?php

namespace App\Services;

use App\Models\Category;
use App\Models\ImportLog;
use App\Models\ImportSource;
use App\Models\Level;
use App\Models\Option;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ApiImportService
{
    /**
     * Run import for a given source.
     * @param ImportSource $source
     * @param string $triggeredBy  manual|schedule|api
     * @param int|null $userId
     * @param bool $dryRun
     * @return ImportLog
     */
    public function run(ImportSource $source, string $triggeredBy = 'manual', ?int $userId = null, bool $dryRun = false): ImportLog
    {
        $log = ImportLog::create([
            'import_source_id' => $source->id,
            'triggered_by' => $triggeredBy,
            'user_id' => $userId,
            'status' => 'running',
            'started_at' => now(),
        ]);

        $startTime = microtime(true);

        try {
            // 1. Fetch
            $payload = $this->fetch($source);

            // 2. Validate structure
            $categories = $payload['data']['categories'] ?? null;
            if (!is_array($categories)) {
                throw new \RuntimeException('Invalid response: data.categories missing.');
            }

            // 3. Insert (unless dry run)
            $counts = $this->insertAll($categories, $dryRun);

            $log->update([
                'status' => 'success',
                'categories_created' => $counts['categories_created'],
                'categories_skipped' => $counts['categories_skipped'],
                'levels_created' => $counts['levels_created'],
                'levels_skipped' => $counts['levels_skipped'],
                'questions_created' => $counts['questions_created'],
                'questions_skipped' => $counts['questions_skipped'],
                'duration_seconds' => (int) round(microtime(true) - $startTime),
                'completed_at' => now(),
            ]);

            if (!$dryRun) {
                $source->update([
                    'last_synced_at' => now(),
                    'last_status' => 'success',
                ]);
            }

            return $log;
        } catch (Throwable $e) {
            Log::error('Import failed', [
                'source_id' => $source->id,
                'error' => $e->getMessage(),
            ]);

            $log->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'duration_seconds' => (int) round(microtime(true) - $startTime),
                'completed_at' => now(),
            ]);

            $source->update(['last_status' => 'failed']);

            return $log;
        }
    }

    /**
     * Fetch JSON from external API.
     */
    private function fetch(ImportSource $source): array
    {
        $url = $source->fullUrl();

        $headers = $source->extra_headers ?? [];
        $headers['Accept'] = 'application/json';

        if ($source->api_key) {
            $headers['Authorization'] = 'Bearer ' . $source->api_key;
        }

        $response = Http::withHeaders($headers)
            ->timeout(30)
            ->retry(2, 500)
            ->send($source->method, $url);

        if (!$response->successful()) {
            throw new \RuntimeException(
                "HTTP {$response->status()}: " . Str::limit($response->body(), 300)
            );
        }

        $json = $response->json();
        if (!is_array($json)) {
            throw new \RuntimeException('Response is not valid JSON.');
        }

        return $json;
    }

    /**
     * Insert categories → levels → questions → options.
     * Wraps in transaction. Skips duplicates.
     */
    private function insertAll(array $categories, bool $dryRun = false): array
    {
        $counts = [
            'categories_created' => 0,
            'categories_skipped' => 0,
            'levels_created' => 0,
            'levels_skipped' => 0,
            'questions_created' => 0,
            'questions_skipped' => 0,
        ];

        $callback = function () use ($categories, $dryRun, &$counts) {
            foreach ($categories as $catData) {
                $catNameEn = $catData['name_en'] ?? '';
                $slug = $catData['slug'] ?? Str::slug($catNameEn);

                if (empty($slug)) {
                    $counts['categories_skipped']++;
                    continue;
                }

                if (Category::where('slug', $slug)->exists()) {
                    $counts['categories_skipped']++;
                    continue;
                }

                if (!$dryRun) {
                    $category = Category::create([
                        'name_bn' => $catData['name_bn'] ?? $catNameEn,
                        'name_en' => $catNameEn,
                        'slug' => $slug,
                        'icon' => $catData['icon'] ?? null,
                        'description_bn' => $catData['description_bn'] ?? null,
                        'description_en' => $catData['description_en'] ?? null,
                        'serial' => (int) ($catData['serial'] ?? 0),
                        'status' => 1,
                    ]);
                } else {
                    $category = new Category();
                }
                $counts['categories_created']++;

                foreach ($catData['levels'] ?? [] as $lvlData) {
                    $serial = (int) ($lvlData['serial'] ?? 1);

                    if (!$dryRun) {
                        $exists = Level::where('category_id', $category->id)
                            ->where('serial', $serial)->exists();
                        if ($exists) {
                            $counts['levels_skipped']++;
                            continue;
                        }
                    }

                    $unlockType = $lvlData['unlock_type'] ?? 'auto';
                    if (!in_array($unlockType, ['auto', 'manual'])) {
                        $unlockType = 'auto';
                    }

                    if (!$dryRun) {
                        $level = Level::create([
                            'category_id' => $category->id,
                            'name_bn' => $lvlData['name_bn'] ?? ($lvlData['name_en'] ?? 'Level ' . $serial),
                            'name_en' => $lvlData['name_en'] ?? ('Level ' . $serial),
                            'serial' => $serial,
                            'pass_mark' => (int) ($lvlData['pass_mark'] ?? 60),
                            'duration_minutes' => (int) ($lvlData['duration_minutes'] ?? 10),
                            'total_marks' => 0,
                            'negative_marking_enabled' => !empty($lvlData['negative_marking_enabled']) ? 1 : 0,
                            'negative_marks_per_wrong' => (float) ($lvlData['negative_marks_per_wrong'] ?? 0),
                            'unlock_type' => $unlockType,
                            'status' => 1,
                        ]);
                    } else {
                        $level = new Level();
                    }
                    $counts['levels_created']++;

                    $totalMarks = 0;

                    foreach ($lvlData['questions'] ?? [] as $qData) {
                        $questionEn = $qData['question_en'] ?? '';
                        $questionBn = $qData['question_bn'] ?? $questionEn;

                        if (empty($questionEn) && empty($questionBn)) {
                            $counts['questions_skipped']++;
                            continue;
                        }

                        if (!$dryRun) {
                            $exists = Question::where('level_id', $level->id)
                                ->where('question_en', $questionEn)
                                ->where('question_bn', $questionBn)
                                ->exists();
                            if ($exists) {
                                $counts['questions_skipped']++;
                                continue;
                            }
                        }

                        $options = $qData['options'] ?? [];
                        if (count($options) < 2) {
                            $counts['questions_skipped']++;
                            continue;
                        }

                        $hasCorrect = collect($options)->contains(fn($o) => !empty($o['is_correct']));
                        if (!$hasCorrect) {
                            $counts['questions_skipped']++;
                            continue;
                        }

                        $marks = (float) ($qData['marks'] ?? 1);

                        if (!$dryRun) {
                            $question = Question::create([
                                'level_id' => $level->id,
                                'question_bn' => $questionBn,
                                'question_en' => $questionEn,
                                'type' => 'mcq',
                                'marks' => $marks,
                                'status' => 1,
                            ]);

                            foreach ($options as $optData) {
                                Option::create([
                                    'question_id' => $question->id,
                                    'option_bn' => $optData['option_bn'] ?? ($optData['option_en'] ?? ''),
                                    'option_en' => $optData['option_en'] ?? ($optData['option_bn'] ?? ''),
                                    'is_correct' => !empty($optData['is_correct']) ? 1 : 0,
                                ]);
                            }
                        }

                        $totalMarks += $marks;
                        $counts['questions_created']++;
                    }

                    if (!$dryRun && $totalMarks > 0) {
                        $level->update(['total_marks' => $totalMarks]);
                    }
                }
            }
        };

        if ($dryRun) {
            $callback();
        } else {
            DB::transaction($callback);
        }

        return $counts;
    }
}
