<?php

declare(strict_types=1);

namespace App\Domains\Admin\Observers;

use App\Domains\Admin\Models\Admin;
use Illuminate\Support\Facades\Log;

final class AdminObserver
{
    public function created(Admin $admin): void
    {
        Log::info('Admin created', [
            'admin_id' => $admin->id,
            'user_id'  => $admin->user_id,
            'role'     => $admin->role,
        ]);
    }

    public function updated(Admin $admin): void
    {
        Log::info('Admin updated', [
            'admin_id' => $admin->id,
            'changes'  => $admin->getDirty(),
        ]);
    }

    public function deleted(Admin $admin): void
    {
        Log::warning('Admin deleted', [
            'admin_id' => $admin->id,
            'user_id'  => $admin->user_id,
        ]);
    }
}
