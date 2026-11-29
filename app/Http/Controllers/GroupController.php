<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroupController extends Controller
{
    /**
     * Display a listing of the groups.
     */
    public function index(): View
    {
        return view('groups.index', [
            'groups' => Group::latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new group.
     */
    public function create(): View
    {
        return view('groups.create');
    }

    /**
     * Store a newly created group in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        Group::create($this->validateGroup($request));

        return redirect()->route('groups.index')->with('status', 'Group created.');
    }

    /**
     * Display the specified group.
     */
    public function show(Group $group): View
    {
        return view('groups.show', [
            'group' => $group,
        ]);
    }

    /**
     * Show the form for editing the specified group.
     */
    public function edit(Group $group): View
    {
        return view('groups.edit', [
            'group' => $group,
        ]);
    }

    /**
     * Update the specified group in storage.
     */
    public function update(Request $request, Group $group): RedirectResponse
    {
        $group->update($this->validateGroup($request, $group));

        return redirect()->route('groups.index')->with('status', 'Group updated.');
    }

    /**
     * Remove the specified group from storage.
     */
    public function destroy(Group $group): RedirectResponse
    {
        $group->delete();

        return redirect()->route('groups.index')->with('status', 'Group deleted.');
    }

    /**
     * Validate the group attributes.
     *
     * @return array<string, mixed>
     */
    private function validateGroup(Request $request, ?Group $group = null): array
    {
        $uniqueName = Rule::unique(Group::class);

        if ($group !== null) {
            $uniqueName->ignore($group->getKey());
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueName],
        ]);
    }
}
