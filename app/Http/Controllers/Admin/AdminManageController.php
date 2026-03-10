<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\Exceptions\AdminException;
use App\Domains\Admin\DTOs\CreateAdminDTO;
use App\Domains\Admin\DTOs\UpdateAdminDTO;
use App\Domains\Admin\Models\Admin;
use App\Domains\Admin\Services\AdminService;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreateAdminRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;

final class AdminManageController extends Controller
{
    public function __construct(
        private readonly AdminService $admins,
    ) {}

    public function index()
    {
        $admins              = $this->admins->paginate(request()->all());
        $availablePermissions = Admin::getAvailablePermissions();
        $users               = User::whereDoesntHave('admin')->orderBy('name')->get(['id', 'name', 'username', 'email']);
        $stats               = $this->admins->getStats();

        return view('admin.admins.index', compact('admins', 'availablePermissions', 'users', 'stats'));
    }

    public function store(CreateAdminRequest $request)
    {
        try {
            $this->admins->create(CreateAdminDTO::fromRequest($request->validated()));
            return redirect()->route('admin.admins.index')->with('success', 'Admin created successfully.');
        } catch (AdminException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        try {
            $this->admins->update($admin, UpdateAdminDTO::fromRequest($request->validated()), auth()->user());
            return redirect()->route('admin.admins.index')->with('success', 'Admin updated successfully.');
        } catch (AdminException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy(Admin $admin)
    {
        try {
            $this->admins->delete($admin, auth()->user());
            return redirect()->route('admin.admins.index')->with('success', 'Admin deleted successfully.');
        } catch (AdminException $e) {
            return redirect()->route('admin.admins.index')->with('error', $e->getMessage());
        }
    }
}
