<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

final class ProjectServeCommand extends Command
{
    protected $signature = 'project:serve
                            {--port=8000 : Port untuk Laravel}
                            {--host=127.0.0.1 : Host untuk Laravel}
                            {--no-npm : Lewati npm run dev}
                            {--simple : Mode sederhana tanpa animasi}';

    protected $description = 'Menjalankan Laravel dan npm run dev secara paralel';

    private array  $spinnerChars = ['⠋','⠙','⠹','⠸','⠼','⠴','⠦','⠧','⠇','⠏'];
    private int    $spinnerIndex = 0;
    private float  $startTime;

    public function handle(): int
    {
        $this->startTime = microtime(true);
        $host    = $this->option('host');
        $port    = $this->option('port');
        $noNpm   = $this->option('no-npm');
        $simple  = $this->option('simple');

        $this->showHeader();
        $this->showSystemInfo($host, $port, $noNpm);

        if (! $this->isValidHost($host)) {
            $this->error("❌ Host tidak valid: {$host}");
            return 1;
        }

        $processes = $this->startProcesses($host, $port, $noNpm);

        $simple ? $this->runSimpleMode($processes) : $this->runAnimatedMode($processes);

        $this->showCompletionStats();
        return 0;
    }

    private function showHeader(): void
    {
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=cyan;options=bold>🚀  LARAVEL DEVELOPMENT SERVER MANAGER</>                  <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showSystemInfo(string $host, string $port, bool $noNpm): void
    {
        $this->line("\n<fg=white;options=bold>📋 KONFIGURASI SISTEM:</>");
        $this->line("  <fg=cyan>•</> Laravel Serve: <fg=green>http://{$host}:{$port}</>");
        $this->line("  <fg=cyan>•</> NPM Dev Server: " . ($noNpm ? "<fg=red>DISABLED</>" : "<fg=green>ENABLED</>"));
        $this->line("  <fg=cyan>•</> PHP Version: <fg=magenta>" . PHP_VERSION . "</>");
        $this->line("\n<fg=white;options=bold>⏳ MEMULAI PROSES...</>\n");
    }

    private function startProcesses(string $host, string $port, bool $noNpm): array
    {
        $laravel = new Process(['php', 'artisan', 'serve', "--host={$host}", "--port={$port}"], base_path());
        $laravel->setTimeout(null);

        $npm = $noNpm ? null : new Process(['npm', 'run', 'dev'], base_path());
        $npm?->setTimeout(null);

        $laravel->start();
        $npm?->start();

        return ['laravel' => $laravel, 'npm' => $npm, 'laravel_ready' => false, 'npm_ready' => false];
    }

    private function runAnimatedMode(array &$processes): void
    {
        $lastUpdate = 0;

        while ($this->anyProcessRunning($processes)) {
            $now = microtime(true);

            if (($now - $lastUpdate) > 0.1) {
                $this->updateDisplay($processes);
                $lastUpdate = $now;
            }

            $this->processOutput($processes);
            usleep(50_000);
        }
    }

    private function runSimpleMode(array &$processes): void
    {
        while ($this->anyProcessRunning($processes)) {
            $this->processOutput($processes);
            usleep(100_000);
        }
    }

    private function updateDisplay(array &$processes): void
    {
        $spinner = $this->spinnerChars[$this->spinnerIndex];
        $this->spinnerIndex = ($this->spinnerIndex + 1) % count($this->spinnerChars);
        $runtime = number_format(microtime(true) - $this->startTime, 1);

        $laravelStatus = $processes['laravel_ready'] ? '<fg=green>✅ READY</>' : "<fg=yellow>{$spinner} STARTING</>";
        $npmStatus = $processes['npm']
            ? ($processes['npm_ready'] ? '<fg=green>✅ READY</>' : "<fg=yellow>{$spinner} BUILDING</>")
            : '<fg=red>❌ DISABLED</>';

        $this->output->write("\033[1A\033[2K");
        $this->line("Laravel: {$laravelStatus}  Vite: {$npmStatus}  ⏱ {$runtime}s");
    }

    private function processOutput(array &$processes): void
    {
        if ($processes['laravel']->isRunning()) {
            if ($out = $processes['laravel']->getIncrementalOutput()) {
                $this->printLines('LARAVEL', $out, 'cyan');
                if (str_contains($out, 'Development Server')) {
                    $processes['laravel_ready'] = true;
                }
            }
            if ($err = $processes['laravel']->getIncrementalErrorOutput()) {
                $this->printLines('LARAVEL-ERR', $err, 'red');
            }
        }

        if ($processes['npm']?->isRunning()) {
            if ($out = $processes['npm']->getIncrementalOutput()) {
                $this->printLines('VITE', $out, 'green');
                if (str_contains($out, 'ready in') || str_contains($out, 'Local:')) {
                    $processes['npm_ready'] = true;
                }
            }
            if ($err = $processes['npm']->getIncrementalErrorOutput()) {
                $this->printLines('VITE-ERR', $err, 'red');
            }
        }
    }

    private function printLines(string $tag, string $output, string $color): void
    {
        foreach (explode("\n", trim($output)) as $line) {
            if (trim($line) !== '') {
                $ts = date('H:i:s');
                $this->line("<fg=gray>{$ts}</> <fg={$color};options=bold>[{$tag}]</> <fg=white>{$line}</>");
            }
        }
    }

    private function anyProcessRunning(array $processes): bool
    {
        return $processes['laravel']->isRunning() || $processes['npm']?->isRunning();
    }

    private function showCompletionStats(): void
    {
        $runtime = number_format(microtime(true) - $this->startTime, 1);
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=green;options=bold>✅ SESSION COMPLETED - Runtime: {$runtime}s</>                  <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function isValidHost(string $host): bool
    {
        return in_array($host, ['localhost', '127.0.0.1', '0.0.0.0'], true)
            || filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)
            || (bool) preg_match('/^[a-zA-Z0-9.-]+$/', $host);
    }
}
