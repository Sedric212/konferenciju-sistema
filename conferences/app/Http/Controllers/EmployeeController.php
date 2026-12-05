<?php

namespace App\Http\Controllers;

use App\Models\Conference;

class EmployeeController extends Controller
{
    public function index()
    {
        return view('employee.index', [
            'conferences' => Conference::orderBy('date')
                ->orderBy('time')
                ->get(),
        ]);
    }

    public function show(int $id)
    {
        $conference = Conference::with('participants')->findOrFail($id);

        return view('employee.show', compact('conference'));
    }
}