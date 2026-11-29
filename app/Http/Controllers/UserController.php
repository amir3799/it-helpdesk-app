<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(): View
    {
        return view('users.index', [
            'users' => User::with('organization')->latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        return view('users.create', $this->formData());
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        User::create($this->validateUser($request));

        return redirect()->route('users.index')->with('status', 'User created.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): View
    {
        return view('users.show', [
            'user' => $user->load('organization'),
        ]);
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        return view('users.edit', array_merge(['user' => $user], $this->formData()));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validateUser($request, $user);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('status', 'User updated.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->getKey() === $request->user()?->getAuthIdentifier()) {
            return redirect()->route('users.index')->with('status', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'User deleted.');
    }

    /**
     * Get the shared data for the user forms.
     *
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'roles' => UserRole::cases(),
            'organizations' => Organization::orderBy('name')->get(),
        ];
    }

    /**
     * Validate the user attributes.
     *
     * @return array<string, mixed>
     */
    private function validateUser(Request $request, ?User $user = null): array
    {
        $uniqueEmail = Rule::unique(User::class);

        if ($user !== null) {
            $uniqueEmail->ignore($user->getKey());
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $uniqueEmail],
            'password' => [$user === null ? 'required' : 'sometimes', 'string', 'min:8'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'organization_id' => ['nullable', 'uuid', Rule::exists('organizations', 'id')],
        ]);
    }
}
