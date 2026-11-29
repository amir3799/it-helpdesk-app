<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StatusController extends Controller
{
    /**
     * Display a listing of the statuses.
     */
    public function index(): View
    {
        return view('statuses.index', [
            'statuses' => Status::latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new status.
     */
    public function create(): View
    {
        return view('statuses.create');
    }

    /**
     * Store a newly created status in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        Status::create($this->validateStatus($request));

        return redirect()->route('statuses.index')->with('status', 'Status created.');
    }

    /**
     * Display the specified status.
     */
    public function show(Status $status): View
    {
        return view('statuses.show', [
            'status' => $status,
        ]);
    }

    /**
     * Show the form for editing the specified status.
     */
    public function edit(Status $status): View
    {
        return view('statuses.edit', [
            'status' => $status,
        ]);
    }

    /**
     * Update the specified status in storage.
     */
    public function update(Request $request, Status $status): RedirectResponse
    {
        $status->update($this->validateStatus($request, $status));

        return redirect()->route('statuses.index')->with('status', 'Status updated.');
    }

    /**
     * Remove the specified status from storage.
     */
    public function destroy(Status $status): RedirectResponse
    {
        $status->delete();

        return redirect()->route('statuses.index')->with('status', 'Status deleted.');
    }

    /**
     * Validate the status attributes.
     *
     * @return array<string, mixed>
     */
    private function validateStatus(Request $request, ?Status $status = null): array
    {
        $uniqueName = Rule::unique(Status::class);

        if ($status !== null) {
            $uniqueName->ignore($status->getKey());
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueName],
        ]);
    }
}
