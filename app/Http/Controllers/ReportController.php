<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * List all reports.
     */
    public function index()
    {
        $reports = Report::with('user')->orderBy('created_at', 'desc')->get();

        return view('reports.index', compact('reports'));
    }

    /**
     * Show the form to generate a new report.
     */
    public function create()
    {
        return view('reports.create');
    }

    /**
     * Store a newly generated report record.
     */
    public function store(Request $request)
    {
        $request->validate([
            'report_type' => 'required|string|max:100',
            'report_date' => 'required|date',
            'file_path'   => 'nullable|string|max:500',
        ]);

        Report::create([
            'report_type'  => $request->report_type,
            'report_date'  => $request->report_date,
            'generated_by' => session('user')->user_id ?? 1,
            'file_path'    => $request->file_path,
            'created_at'   => now(),
        ]);

        return redirect()->route('reports.index')->with('success', 'Report created successfully.');
    }

    /**
     * Show a single report.
     */
    public function show($id)
    {
        $report = Report::with('user')->findOrFail($id);

        return view('reports.show', compact('report'));
    }

    /**
     * Download a report file.
     */
    public function download($id)
    {
        $report = Report::findOrFail($id);

        if ($report->file_path && Storage::exists($report->file_path)) {
            return Storage::download($report->file_path);
        }

        return redirect()->back()->with('error', 'File not found.');
    }

    /**
     * Delete a report.
     */
    public function destroy($id)
    {
        $report = Report::findOrFail($id);

        if ($report->file_path && Storage::exists($report->file_path)) {
            Storage::delete($report->file_path);
        }

        $report->delete();

        return redirect()->route('reports.index')->with('success', 'Report deleted.');
    }
}
