<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $conferences = Conference::with('participants')
            ->orderBy('date')
            ->orderBy('time')
            ->get()
            ->filter(fn (Conference $conference) => $conference->isUpcoming());

        return view('client.index', compact('conferences'));
    }

    public function show(int $id)
    {
        $conference = Conference::with('participants')->findOrFail($id);

        abort_unless($conference->isUpcoming(), 404);

        return view('client.show', compact('conference'));
    }

    public function register(Request $request, int $id)
    {
        $user = $request->user();

        abort_unless($user, 401);
        abort_unless($user->roles()->where('name', 'client')->exists(), 403);

        $conference = Conference::findOrFail($id);

        abort_unless($conference->isUpcoming(), 404);

        $conference->participants()->syncWithoutDetaching([$user->id]);

        return to_route('client.show', $id)
            ->with('status', __('messages.registered'));
    }
}