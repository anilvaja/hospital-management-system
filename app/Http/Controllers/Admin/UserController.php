<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['roles', 'staffProfile.department']);

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%");
        }

        if ($request->filled('role')) {
            $roleName = $request->input('role');
            $query->whereHas('roles', function ($q) use ($roleName) {
                $q->where('name', $roleName);
            });
        }

        $users = $query->orderBy('id', 'desc')->paginate(15);
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::where('name', '!=', 'Patient')->get();
        $departments = Department::where('is_active', true)->get();

        return view('admin.users.create', compact('roles', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|exists:roles,name',
            'department_id' => 'nullable|exists:departments,id',
            'designation' => 'nullable|string|max:100',
            'speciality' => 'nullable|string|max:100',
            'consultation_fee' => 'nullable|numeric|min:0',
            'qualification' => 'nullable|string|max:100',
            'experience_years' => 'nullable|integer|min:0',
            'registration_no' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        StaffProfile::create([
            'user_id' => $user->id,
            'department_id' => $validated['department_id'] ?? null,
            'designation' => $validated['designation'] ?? $validated['role'],
            'speciality' => $validated['speciality'] ?? null,
            'consultation_fee' => $validated['consultation_fee'] ?? 0.00,
            'qualification' => $validated['qualification'] ?? null,
            'experience_years' => $validated['experience_years'] ?? 0,
            'registration_no' => $validated['registration_no'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'joining_date' => now()->toDateString(),
        ]);

        return redirect()->route('users.index')
            ->with('success', "Staff user '{$user->name}' created successfully with role '{$validated['role']}'!");
    }

    public function edit(User $user)
    {
        $user->load(['roles', 'staffProfile']);
        $roles = Role::where('name', '!=', 'Patient')->get();
        $departments = Department::where('is_active', true)->get();

        return view('admin.users.edit', compact('user', 'roles', 'departments'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|exists:roles,name',
            'department_id' => 'nullable|exists:departments,id',
            'designation' => 'nullable|string|max:100',
            'speciality' => 'nullable|string|max:100',
            'consultation_fee' => 'nullable|numeric|min:0',
            'qualification' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        $user->syncRoles([$validated['role']]);

        $user->staffProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'department_id' => $validated['department_id'] ?? null,
                'designation' => $validated['designation'] ?? $validated['role'],
                'speciality' => $validated['speciality'] ?? null,
                'consultation_fee' => $validated['consultation_fee'] ?? 0.00,
                'qualification' => $validated['qualification'] ?? null,
                'phone' => $validated['phone'] ?? null,
            ]
        );

        return redirect()->route('users.index')->with('success', "User '{$user->name}' updated successfully.");
    }
}
