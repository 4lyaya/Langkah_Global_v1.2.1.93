<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

final class ProjectSetupCommand extends Command
{
    protected $signature = 'project:setup
                            {--no-npm : Lewati npm install & build}
                            {--no-migrate : Lewati migrate & seeding}
                            {--fresh : Jalankan migrate:fresh --seed}
                            {--simple : Mode sederhana tanpa animasi}';

    protected $description = 'Setup otomatis seluruh proyek Laravel';

    private float $startTime;

    public function handle(): int
    {
        $this->startTime = microtime(true);
        $this->showHeader();

        $results = [
            'env'          => $this->setupEnv(),
            'composer'     => $this->setupComposer(),
            'app_key'      => $this->generateAppKey(),
            'storage'      => $this->createStorageLink(),
            'database'     => $this->setupDatabase(),
            'assets'       => $this->setupAssets(),
            'optimization' => $this->optimizeApplication(),
        ];

        $this->showCompletion($results);
        return 0;
    }

    private function showHeader(): void
    {
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=cyan;options=bold>🏗️  LARAVEL PROJECT SETUP AUTOMATION</>                      <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");
        $this->line("\n<fg=white;options=bold>📋 KONFIGURASI:</>");
        $this->line("  <fg=cyan>•</> NPM: " . ($this->option('no-npm') ? "<fg=red>DISABLED</>" : "<fg=green>ENABLED</>"));
        $this->line("  <fg=cyan>•</> DB Migrate: " . ($this->option('no-migrate') ? "<fg=red>DISABLED</>" : "<fg=green>ENABLED</>"));
        $this->line("  <fg=cyan>•</> Fresh DB: " . ($this->option('fresh') ? "<fg=yellow>YES</>" : "<fg=gray>NO</>"));
        $this->line("\n<fg=white;options=bold>🚀 MEMULAI SETUP...</>\n");
    }

    private function setupEnv(): array
    {
        return $this->runSection('Konfigurasi Environment', function () {
            $envPath     = base_path('.env');
            $examplePath = base_path('.env.example');

            if (! File::exists($envPath)) {
                if (File::exists($examplePath)) {
                    File::copy($examplePath, $envPath);
                    return ['status' => 'success', 'message' => 'File .env dibuat dari .env.example'];
                }
                return ['status' => 'warning', 'message' => '.env.example tidak ditemukan'];
            }

            return ['status' => 'skipped', 'message' => 'File .env sudah ada'];
        });
    }

    private function setupComposer(): array
    {
        return $this->runSection('Install Composer Dependencies', function () {
            $this->execProcess(['composer', 'install', '--no-interaction', '--prefer-dist']);
            return ['status' => 'success', 'message' => 'Dependencies berhasil diinstall'];
        });
    }

    private function generateAppKey(): array
    {
        return $this->runSection('Generate Application Key', function () {
            if (! env('APP_KEY')) {
                Artisan::call('key:generate', ['--force' => true]);
                return ['status' => 'success', 'message' => 'APP_KEY berhasil digenerate'];
            }
            return ['status' => 'skipped', 'message' => 'APP_KEY sudah ada'];
        });
    }

    private function createStorageLink(): array
    {
        return $this->runSection('Create Storage Link', function () {
            if (! file_exists(public_path('storage'))) {
                Artisan::call('storage:link');
                return ['status' => 'success', 'message' => 'Storage link berhasil dibuat'];
            }
            return ['status' => 'skipped', 'message' => 'Storage link sudah ada'];
        });
    }

    private function setupDatabase(): array
    {
        if ($this->option('no-migrate')) {
            return ['status' => 'skipped', 'message' => 'Database setup dilewati'];
        }

        return $this->runSection('Setup Database', function () {
            if ($this->option('fresh')) {
                Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
                return ['status' => 'success', 'message' => 'Database direset dan di-seed'];
            }

            Artisan::call('migrate', ['--seed' => true, '--force' => true]);
            return ['status' => 'success', 'message' => 'Migration & seeding selesai'];
        });
    }

    private function setupAssets(): array
    {
        if ($this->option('no-npm')) {
            return ['status' => 'skipped', 'message' => 'Asset build dilewati'];
        }

        return $this->runSection('Build Frontend Assets', function () {
            $this->execProcess(['npm', 'ci', '--silent']);
            $this->execProcess(['npm', 'run', 'build', '--silent']);
            return ['status' => 'success', 'message' => 'Assets berhasil dibuild'];
        });
    }

    private function optimizeApplication(): array
    {
        return $this->runSection('Application Optimization', function () {
            Artisan::call('optimize:clear');
            Artisan::call('optimize');
            Artisan::call('view:cache');
            return ['status' => 'success', 'message' => 'Aplikasi dioptimalkan'];
        });
    }

    private function runSection(string $title, callable $callback): array
    {
        $start = microtime(true);
        $this->line("  <fg=cyan>▶</> {$title}...");

        try {
            $result             = $callback();
            $result['duration'] = number_format(microtime(true) - $start, 2);
            $this->printResult($result, $title);
            return $result;
        } catch (\Throwable $e) {
            $result = ['status' => 'error', 'message' => $e->getMessage(), 'duration' => number_format(microtime(true) - $start, 2)];
            $this->error("  ❌ {$title}: {$e->getMessage()}");
            return $result;
        }
    }

    private function printResult(array $result, string $title): void
    {
        $icons  = ['success' => '✅', 'skipped' => '⚡', 'warning' => '⚠️',  'error' => '❌'];
        $colors = ['success' => 'green', 'skipped' => 'yellow', 'warning' => 'blue', 'error' => 'red'];

        $icon  = $icons[$result['status']] ?? '🔹';
        $color = $colors[$result['status']] ?? 'gray';

        $this->line("  {$icon} <fg={$color}>{$title}</> <fg=gray>({$result['duration']}s)</>");

        if (isset($result['message'])) {
            $this->line("     <fg=gray>{$result['message']}</>");
        }
    }

    private function showCompletion(array $results): void
    {
        $total    = number_format(microtime(true) - $this->startTime, 2);
        $success  = count(array_filter($results, fn ($r) => $r['status'] === 'success'));
        $skipped  = count(array_filter($results, fn ($r) => $r['status'] === 'skipped'));
        $errors   = count(array_filter($results, fn ($r) => $r['status'] === 'error'));

        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=green;options=bold>✅ SETUP COMPLETE</>  <fg=green>{$success} ok</>  <fg=yellow>{$skipped} skipped</>  <fg=red>{$errors} failed</>  <fg=gray>{$total}s</>  <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");

        if ($errors === 0) {
            $this->line("\n<fg=green;options=bold>🎉 Proyek siap! Jalankan:</>");
            $this->line("  <fg=cyan>php artisan project:serve</>  <fg=gray># Dev server + hot reload</>");
        } else {
            $this->line("\n<fg=yellow;options=bold>⚠️ Beberapa tahap gagal. Periksa error di atas.</>");
        }
    }

    private function execProcess(array $command): void
    {
        $process = new Process($command, base_path());
        $process->setTimeout(300);
        $process->run(function ($type, $buffer) {
            foreach (explode("\n", trim($buffer)) as $line) {
                if (trim($line) !== '') {
                    $this->line("   <fg=gray>{$line}</>");
                }
            }
        });

        if (! $process->isSuccessful()) {
            throw new \RuntimeException("Command failed: " . $process->getErrorOutput());
        }
    }
}
