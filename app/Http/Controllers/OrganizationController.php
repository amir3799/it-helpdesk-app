<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganizationController extends Controller
{
    /**
     * Display a listing of the organizations.
     */
    public function index(): View
    {
        return view('organizations.index', [
            'organizations' => Organization::latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new organization.
     */
    public function create(): View
    {
        return view('organizations.create');
    }

    /**
     * Store a newly created organization in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        Organization::create($this->validateOrganization($request));

        return redirect()->route('organizations.index')->with('status', 'Organization created.');
    }

    /**
     * Display the specified organization.
     */
    public function show(Organization $organization): View
    {
        return view('organizations.show', [
            'organization' => $organization,
        ]);
    }

    /**
     * Show the form for editing the specified organization.
     */
    public function edit(Organization $organization): View
    {
        return view('organizations.edit', [
            'organization' => $organization,
        ]);
    }

    /**
     * Update the specified organization in storage.
     */
    public function update(Request $request, Organization $organization): RedirectResponse
    {
        $organization->update($this->validateOrganization($request, $organization));

        return redirect()->route('organizations.index')->with('status', 'Organization updated.');
    }

    /**
     * Remove the specified organization from storage.
     */
    public function destroy(Organization $organization): RedirectResponse
    {
        $organization->delete();

        return redirect()->route('organizations.index')->with('status', 'Organization deleted.');
    }

    /**
     * Validate the organization attributes.
     *
     * @return array<string, mixed>
     */
    private function validateOrganization(Request $request, ?Organization $organization = null): array
    {
        $uniqueName = Rule::unique(Organization::class);

        if ($organization !== null) {
            $uniqueName->ignore($organization->getKey());
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueName],
            'share_tickets' => ['sometimes', 'boolean'],
        ]);
    }
}
