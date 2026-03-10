<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class ProjectServeCommand extends Command
{
    protected $signature = 'project:serve
                            {--port=8000 : Port untuk Laravel}
                            {--host=127.0.0.1 : IP address/Host untuk Laravel}
                            {--no-npm : Lewati npm run dev}
                            {--simple : Mode sederhana tanpa animasi}';

    protected $description = 'Menjalankan Laravel dan npm run dev secara paralel untuk pengembangan cepat';

    private $spinnerChars = ['⠋', '⠙', '⠹', '⠸', '⠼', '⠴', '⠦', '⠧', '⠇', '⠏'];
    private $spinnerIndex = 0;
    private $startTime;

    public function handle()
    {
        $this->startTime = microtime(true);
        $port = $this->option('port');
        $host = $this->option('host');
        $noNpm = $this->option('no-npm');
        $simpleMode = $this->option('simple');

        $this->showHeader();
        $this->showSystemInfo($host, $port, $noNpm);

        // Validasi IP address
        if (!$this->isValidHost($host)) {
            $this->error("❌ IP address/Host tidak valid: {$host}");
            $this->line("💡 Gunakan format IP yang valid (contoh: 127.0.0.1, 0.0.0.0, 192.168.1.100) atau hostname");
            return 1;
        }

        $processes = $this->startProcesses($host, $port, $noNpm);

        if ($simpleMode) {
            $this->runSimpleMode($processes);
        } else {
            $this->runAnimatedMode($processes);
        }

        $this->showCompletionStats();
        return 0;
    }

    private function showHeader()
    {
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=cyan;options=bold>🚀  LARAVEL DEVELOPMENT SERVER MANAGER</>                  <fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=gray>Menjalankan environment development dengan performa optimal</fg=gray> <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showSystemInfo($host, $port, $noNpm)
    {
        $this->line("\n<fg=white;options=bold>📋 KONFIGURASI SISTEM:</>");
        $this->line("  <fg=cyan>•</> Laravel Serve: <fg=green>http://{$host}:{$port}</>");
        $this->line("  <fg=cyan>•</> NPM Dev Server: " . ($noNpm ? "<fg=red>DISABLED</>" : "<fg=green>ENABLED</>"));
        $this->line("  <fg=cyan>•</> Working Directory: <fg=yellow>" . base_path() . "</>");
        $this->line("  <fg=cyan>•</> PHP Version: <fg=magenta>" . PHP_VERSION . "</>");
        $this->line("  <fg=cyan>•</> Timestamp: <fg=gray>" . date('Y-m-d H:i:s') . "</>");

        // Tampilkan informasi akses jaringan
        $this->showNetworkInfo($host, $port);

        $this->line("\n<fg=white;options=bold>⏳ MEMULAI PROSES...</>\n");
    }

    private function showNetworkInfo($host, $port)
    {
        $this->line("  <fg=cyan>•</> Network Access:");

        if ($host === '127.0.0.1' || $host === 'localhost') {
            $this->line("    <fg=yellow>    ↳ Local:</> <fg=green>http://{$host}:{$port}</>");
            $this->line("    <fg=gray>    ↳ Note: Hanya dapat diakses dari komputer ini</>");
        } elseif ($host === '0.0.0.0') {
            $this->line("    <fg=yellow>    ↳ Local:</> <fg=green>http://127.0.0.1:{$port}</>");
            $this->line("    <fg=green>    ↳ Network:</> <fg=green>http://[IP-AND]:{$port}</>");
            $this->line("    <fg=blue>    ↳ Status:</> Dapat diakses dari semua jaringan");
        } else {
            $this->line("    <fg=yellow>    ↳ Local:</> <fg=green>http://{$host}:{$port}</>");
            $this->line("    <fg=green>    ↳ Network:</> <fg=green>http://{$host}:{$port}</>");

            if ($this->isPrivateIP($host)) {
                $this->line("    <fg=blue>    ↳ Status:</> Dapat diakses dari jaringan lokal");
            } else {
                $this->line("    <fg=blue>    ↳ Status:</> IP address spesifik");
            }
        }
    }

    private function startProcesses($host, $port, $noNpm)
    {
        $laravel = new Process(['php', 'artisan', 'serve', '--host=' . $host, '--port=' . $port], base_path());
        $laravel->setTimeout(null);

        $npm = $noNpm ? null : new Process(['npm', 'run', 'dev'], base_path());
        if ($npm) {
            $npm->setTimeout(null);
        }

        // Jalankan proses
        $laravel->start();
        if ($npm) {
            $npm->start();
        }

        return [
            'laravel' => $laravel,
            'npm' => $npm,
            'laravel_ready' => false,
            'npm_ready' => false
        ];
    }

    private function runAnimatedMode(&$processes)
    {
        $lastUpdate = 0;
        $this->showInitialStatus($processes);

        while ($this->anyProcessRunning($processes)) {
            $currentTime = microtime(true);

            // Update status setiap 100ms
            if (($currentTime - $lastUpdate) > 0.1) {
                $this->updateAnimatedDisplay($processes);
                $lastUpdate = $currentTime;
            }

            $this->processOutput($processes);
            usleep(50000); // 50ms
        }
    }

    private function runSimpleMode(&$processes)
    {
        $this->line("<fg=yellow>🔧 MODE SEDERHANA DIAKTIFKAN</>\n");

        while ($this->anyProcessRunning($processes)) {
            $this->processOutput($processes);
            usleep(100000); // 100ms
        }
    }

    private function showInitialStatus($processes)
    {
        $this->line("<fg=blue>┌───────────────────┬───────────────────┬──────────────────────┐</>");
        $this->line("<fg=blue>│</> <fg=white;options=bold>PROSES</>           <fg=blue>│</> <fg=white;options=bold>STATUS</>           <fg=blue>│</> <fg=white;options=bold>INFORMASI</>            <fg=blue>│</>");
        $this->line("<fg=blue>├───────────────────┼───────────────────┼──────────────────────┤</>");
        $this->line(sprintf(
            "<fg=blue>│</> <fg=cyan>%s</> <fg=blue>│</> %s <fg=blue>│</> %s <fg=blue>│</>",
            $this->padText("Laravel Server", 17),
            $this->padText("<yellow>⏳ STARTING</yellow>", 17),
            $this->padText("Initializing...", 20)
        ));
        $this->line(sprintf(
            "<fg=blue>│</> <fg=green>%s</> <fg=blue>│</> %s <fg=blue>│</> %s <fg=blue>│</>",
            $this->padText("Vite Dev Server", 17),
            $this->padText($processes['npm'] ? "<yellow>⏳ STARTING</yellow>" : "<red>❌ DISABLED</red>", 17),
            $this->padText($processes['npm'] ? "Building assets..." : "Skipped by user", 20)
        ));
        $this->line("<fg=blue>└───────────────────┴───────────────────┴──────────────────────┘</>");

        // Move cursor up untuk update animasi
        $this->output->write("\033[5A");
    }

    private function updateAnimatedDisplay($processes)
    {
        $spinner = $this->spinnerChars[$this->spinnerIndex];
        $this->spinnerIndex = ($this->spinnerIndex + 1) % count($this->spinnerChars);

        $runtime = number_format(microtime(true) - $this->startTime, 1);

        $laravelStatus = $processes['laravel_ready'] ?
            "<fg=green>✅ READY</fg=green>" :
            "<fg=yellow>" . $spinner . " STARTING</fg=yellow>";

        $npmStatus = $processes['npm'] ?
            ($processes['npm_ready'] ?
                "<fg=green>✅ READY</fg=green>" :
                "<fg=yellow>" . $spinner . " BUILDING</fg=yellow>") :
            "<fg=red>❌ DISABLED</fg=red>";

        // Update status lines
        $this->output->write("\033[2A"); // Move up 2 lines

        $this->line(sprintf(
            "\033[2K<fg=blue>│</> <fg=cyan>%s</> <fg=blue>│</> %s <fg=blue>│</> %s <fg=blue>│</>",
            $this->padText("Laravel Server", 17),
            $this->padText($laravelStatus, 17),
            $this->padText("Runtime: " . $runtime . "s", 20)
        ));

        $this->line(sprintf(
            "\033[2K<fg=blue>│</> <fg=green>%s</> <fg=blue>│</> %s <fg=blue>│</> %s <fg=blue>│</>",
            $this->padText("Vite Dev Server", 17),
            $this->padText($npmStatus, 17),
            $this->padText($processes['npm'] ? "Watching files..." : "Skipped by user", 20)
        ));

        $this->output->write("\033[2B"); // Move back down
    }

    private function processOutput(&$processes)
    {
        // Process Laravel output
        if ($processes['laravel']->isRunning()) {
            if ($output = $processes['laravel']->getIncrementalOutput()) {
                $this->displayOutput('LARAVEL', $output, 'cyan');
                if (str_contains($output, 'Development Server')) {
                    $processes['laravel_ready'] = true;
                }
            }
            if ($error = $processes['laravel']->getIncrementalErrorOutput()) {
                $this->displayOutput('LARAVEL-ERR', $error, 'red');
            }
        }

        // Process NPM output
        if ($processes['npm'] && $processes['npm']->isRunning()) {
            if ($output = $processes['npm']->getIncrementalOutput()) {
                $this->displayOutput('VITE', $output, 'green');
                if (str_contains($output, 'ready in') || str_contains($output, 'Local:')) {
                    $processes['npm_ready'] = true;
                }
            }
            if ($error = $processes['npm']->getIncrementalErrorOutput()) {
                $this->displayOutput('VITE-ERR', $error, 'red');
            }
        }
    }

    private function displayOutput($type, $output, $color)
    {
        $lines = explode("\n", trim($output));
        foreach ($lines as $line) {
            if (!empty(trim($line))) {
                $timestamp = date('H:i:s');
                $this->line("<fg=gray>{$timestamp}</> <fg={$color};options=bold>[{$type}]</> <fg=white>{$line}</>");
            }
        }
    }

    private function anyProcessRunning($processes)
    {
        return $processes['laravel']->isRunning() ||
            ($processes['npm'] && $processes['npm']->isRunning());
    }

    private function showCompletionStats()
    {
        $runtime = number_format(microtime(true) - $this->startTime, 1);

        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=green;options=bold>✅ DEVELOPMENT SESSION COMPLETED</>                        <fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=gray>Total runtime: {$runtime} seconds</fg=gray>                    <fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=gray>Session ended at: " . date('Y-m-d H:i:s') . "</fg=gray>         <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function padText($text, $length)
    {
        // Remove ANSI color codes for length calculation
        $plainText = preg_replace('/\<[^>]*\>/', '', $text);
        $plainLength = strlen($plainText);

        if ($plainLength >= $length) {
            return $text;
        }

        return $text . str_repeat(' ', $length - $plainLength);
    }

    /**
     * Validasi host/IP address
     */
    private function isValidHost($host)
    {
        // Validasi untuk localhost
        if ($host === 'localhost' || $host === '127.0.0.1' || $host === '0.0.0.0') {
            return true;
        }

        // Validasi IPv4
        if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return true;
        }

        // Validasi hostname (opsional)
        if (preg_match('/^[a-zA-Z0-9.-]+$/', $host)) {
            return true;
        }

        return false;
    }

    /**
     * Cek apakah IP termasuk private IP range
     */
    private function isPrivateIP($ip)
    {
        $privateRanges = [
            '10.0.0.0/8',
            '172.16.0.0/12',
            '192.168.0.0/16',
            '127.0.0.0/8',
            '169.254.0.0/16'
        ];

        foreach ($privateRanges as $range) {
            if ($this->ipInRange($ip, $range)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Cek jika IP berada dalam range tertentu
     */
    private function ipInRange($ip, $range)
    {
        list($subnet, $bits) = explode('/', $range);
        $ip = ip2long($ip);
        $subnet = ip2long($subnet);
        $mask = -1 << (32 - $bits);
        $subnet &= $mask;

        return ($ip & $mask) == $subnet;
    }
}
