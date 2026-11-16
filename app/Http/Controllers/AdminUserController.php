<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:120',
            'role' => 'nullable|in:admin,employer,job_seeker',
            'status' => 'nullable|in:active,inactive',
        ]);

        $query = User::query();

        if (! empty($filters['q'])) {
            $query->where(function ($query) use ($filters) {
                $query->where('name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('email', 'like', '%'.$filters['q'].'%')
                    ->orWhere('company_name', 'like', '%'.$filters['q'].'%');
            });
        }

        if (! empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (isset($filters['status'])) {
            $query->where('is_active', $filters['status'] === 'active');
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('dashboard.users', compact('users'));
    }

    public function updateStatus(Request $request, User $user)
    {
        abort_if($request->user()->is($user), 422, 'You cannot deactivate your own account.');

        $data = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $user->update(['is_active' => $data['is_active']]);

        return back()->with('success', __('Account status updated.'));
    }
}
