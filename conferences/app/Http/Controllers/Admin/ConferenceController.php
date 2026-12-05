<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;

class ConferenceController extends Controller
{
    public function index()
    {
        return view('admin.conferences.index', [
            'conferences' => Conference::orderBy('date')
                ->orderBy('time')
                ->get(),
        ]);
    }

    public function create()
    {
        return view('admin.conferences.create');
    }

    public function store(ConferenceRequest $request)
    {
        Conference::create($request->validated());

        return to_route('admin.conferences.index')
            ->with('status', __('messages.saved'));
    }

    public function edit(int $id)
    {
        return view('admin.conferences.edit', [
            'conference' => Conference::findOrFail($id),
        ]);
    }

    public function update(ConferenceRequest $request, int $id)
    {
        $conference = Conference::findOrFail($id);
        $conference->update($request->validated());

        return to_route('admin.conferences.index')
            ->with('status', __('messages.saved'));
    }

    public function destroy(int $id)
    {
        $conference = Conference::findOrFail($id);

        abort_unless(
            $conference->isUpcoming(),
            403,
            __('messages.no_delete')
        );

        $conference->delete();

        return to_route('admin.conferences.index')
            ->with('status', __('messages.deleted'));
    }
}