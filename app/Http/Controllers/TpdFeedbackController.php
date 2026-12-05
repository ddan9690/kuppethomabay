<?php

namespace App\Http\Controllers;

use App\Models\SubCounty;
use App\Models\TpdFeedback;
use Illuminate\Http\Request;

class TpdFeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = TpdFeedback::with('subCounty')
            ->latest()
            ->paginate(20);

        return view('pages.backend.tpd.index', compact('feedbacks'));
    }

    public function create()
    {
        $subCounties = SubCounty::all();

        return view('pages.frontend.tpd-feedback', compact('subCounties'));
    }

    /**
     * Store a new TPD feedback submission
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'sub_county_id' => 'required|exists:sub_counties,id',
            'feedback'      => 'required|string',
        ]);

        $report = TpdFeedback::create([
            'name'          => $validated['name'],
            'sub_county_id' => $validated['sub_county_id'],
            'feedback'      => $validated['feedback'],
        ]);

        return response()->json([
            'message' => 'Thank you! Your TPD feedback has been submitted.',
            'data'    => $report,
        ], 201);
    }
}