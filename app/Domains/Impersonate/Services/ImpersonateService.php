<?php

declare(strict_types=1);

namespace App\Domains\Impersonate\Services;

use App\Domains\Impersonate\Actions\StartImpersonateAction;
use App\Domains\Impersonate\Actions\StopImpersonateAction;
use App\Domains\Impersonate\DTOs\ImpersonateDTO;
use App\Domains\User\Models\User;

final class ImpersonateService
{
    public function __construct(
        private readonly StartImpersonateAction $start,
        private readonly StopImpersonateAction  $stop,
    ) {}

    public function start(User $impersonator, User $target): void
    {
        $this->start->execute($impersonator, $target);
    }

    public function stop(): User
    {
        return $this->stop->execute();
    }

    public function isImpersonating(): bool
    {
        return ImpersonateDTO::fromSession() !== null;
    }

    public function getOriginalUser(): ?User
    {
        $dto = ImpersonateDTO::fromSession();
        return $dto ? User::find($dto->impersonatorId) : null;
    }

    public function getStatus(): array
    {
        if (!$this->isImpersonating()) {
            return ['is_impersonating' => false];
        }

        return [
            'is_impersonating'  => true,
            'impersonator_name' => $this->getOriginalUser()?->name ?? 'Admin',
        ];
    }
}
