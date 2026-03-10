<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

final class MakeDomainCommand extends Command
{
    protected $signature   = 'make:domain {name : The domain name (e.g. Product)}';
    protected $description = 'Scaffold a complete DDD Domain directory with all standard files';

    private array $directories = [
        'Actions', 'Contracts', 'DTOs', 'Exceptions',
        'Models', 'Observers', 'Policies', 'Repositories',
        'Resources', 'Services',
    ];

    public function handle(): int
    {
        $name    = Str::studly($this->argument('name'));
        $basePath = app_path("Domains/{$name}");

        if (File::exists($basePath)) {
            $this->error("Domain [{$name}] already exists!");
            return Command::FAILURE;
        }

        foreach ($this->directories as $dir) {
            File::makeDirectory("{$basePath}/{$dir}", 0755, true);
        }

        $this->createStubs($name, $basePath);

        $this->info("Domain [{$name}] scaffolded successfully at app/Domains/{$name}/");
        $this->line('');
        $this->line('  Next steps:');
        $this->line("  1. Add {$name}RepositoryInterface to app/Core/Contracts/");
        $this->line("  2. Register the binding in app/Providers/DomainServiceProvider.php");
        $this->line("  3. Run: php artisan make:migration create_" . Str::plural(Str::snake($name)) . "_table");

        return Command::SUCCESS;
    }

    private function createStubs(string $name, string $basePath): void
    {
        $lower = Str::snake($name);
        $plural = Str::plural($lower);

        // Model
        File::put("{$basePath}/Models/{$name}.php", <<<PHP
<?php

declare(strict_types=1);

namespace App\Domains\\{$name}\\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class {$name} extends Model
{
    use HasFactory, SoftDeletes;

    protected \$fillable = [];
}
PHP);

        // Service interface
        File::put("{$basePath}/Contracts/{$name}ServiceInterface.php", <<<PHP
<?php

declare(strict_types=1);

namespace App\Domains\\{$name}\\Contracts;

interface {$name}ServiceInterface
{
    // Define your service methods here
}
PHP);

        // Service
        File::put("{$basePath}/Services/{$name}Service.php", <<<PHP
<?php

declare(strict_types=1);

namespace App\Domains\\{$name}\\Services;

use App\Domains\\{$name}\\Contracts\\{$name}ServiceInterface;

final class {$name}Service implements {$name}ServiceInterface
{
    // Implement your service methods here
}
PHP);

        // Exception
        File::put("{$basePath}/Exceptions/{$name}Exception.php", <<<PHP
<?php

declare(strict_types=1);

namespace App\Domains\\{$name}\\Exceptions;

use App\Core\Exceptions\DomainException;

final class {$name}Exception extends DomainException
{
    public static function notFound(): self { return new self('{$name} not found.', 404); }
}
PHP);

        $this->line("  Created: Models, Services, Contracts, Exceptions, and more.");
    }
}
