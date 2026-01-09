<?php

namespace App\Http\Controllers;

use App\Models\DcChecklist;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class ChecklistController extends Controller
{
    public function index(Request $request)
    {
        $query = DcChecklist::query();

        // Filter tanggal
        if ($request->filled('date')) {
            $query->where('date', $request->date);
        } else {
            // default: hari ini
            $query->where('date', now()->toDateString());
        }

        $checklists = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view('checklist.index', compact('checklists'));
    }
    public function create()
    {
        return view('checklist.create');
    }

    public function store(Request $request)
    {
        DcChecklist::create([
            'date' => $request->date,
            'shift' => $request->shift,
            'officer' => $request->officer,
            'checklist' => $request->checklist,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Checklist tersimpan');
    }
    public function show($id)
    {
        $checklist = DcChecklist::findOrFail($id);
        return view('checklist.show', compact('checklist'));
    }
}
