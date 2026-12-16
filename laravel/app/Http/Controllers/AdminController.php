<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.index');
    }

    public function users(): View
    {
        $users = User::withTrashed()->latest('id')->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function delete(Request $request, string $id): RedirectResponse
    {
        abort_if((int) $request->user()->getKey() === (int) $id, 403);

        DB::transaction(function () use ($id): void {
            $user = $this->findAccountForUpdate($id);
            if (! $user->trashed()) {
                $user->delete();
            }
        });

        return to_route('admin.users')->with('success', 'Аккаунт заблокирован.');
    }

    public function restore(string $id): RedirectResponse
    {
        DB::transaction(function () use ($id): void {
            $user = $this->findAccountForUpdate($id);
            if ($user->trashed()) {
                $user->restore();
            }
        });

        return to_route('admin.users')->with('success', 'Аккаунт восстановлен.');
    }

    private function findAccountForUpdate(string $id): User
    {
        $key = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        abort_if($key === false, 404);

        return User::withTrashed()->lockForUpdate()->findOrFail($key);
    }
}
