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
            'generated_by' => auth()->id() ?? 1,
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
        $path   = $report->file_path;

        if (empty($path)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        $candidates = array_unique(array_filter([
            $path,
            preg_replace('#^/storage/#', '', $path),
            preg_replace('#^storage/#', '', $path),
            preg_replace('#^/storage/app/public/#', '', $path),
            preg_replace('#^storage/app/public/#', '', $path),
        ]));

        foreach ($candidates as $candidate) {
            if (Storage::disk('local')->exists($candidate)) {
                return Storage::disk('local')->download($candidate);
            }
            if (Storage::disk('public')->exists($candidate)) {
                return Storage::disk('public')->download($candidate);
            }
        }

        foreach ($candidates as $candidate) {
            if (file_exists($candidate)) {
                return response()->download($candidate);
            }
            if (file_exists(storage_path('app/' . $candidate))) {
                return response()->download(storage_path('app/' . $candidate));
            }
            if (file_exists(storage_path('app/public/' . $candidate))) {
                return response()->download(storage_path('app/public/' . $candidate));
            }
            if (file_exists(public_path($candidate))) {
                return response()->download(public_path($candidate));
            }
        }

        return redirect()->back()->with('error', 'File not found.');
    }

    /**
     * Delete a report.
     */
    public function destroy($id)
    {
        $report = Report::findOrFail($id);
        $path   = $report->file_path;

        if (!empty($path)) {
            $candidates = array_unique(array_filter([
                $path,
                preg_replace('#^/storage/#', '', $path),
                preg_replace('#^storage/#', '', $path),
                preg_replace('#^/storage/app/public/#', '', $path),
                preg_replace('#^storage/app/public/#', '', $path),
            ]));

            foreach ($candidates as $candidate) {
                if (Storage::disk('local')->exists($candidate)) {
                    Storage::disk('local')->delete($candidate);
                    break;
                }
                if (Storage::disk('public')->exists($candidate)) {
                    Storage::disk('public')->delete($candidate);
                    break;
                }
                if (file_exists(storage_path('app/' . $candidate))) {
                    unlink(storage_path('app/' . $candidate));
                    break;
                }
                if (file_exists(storage_path('app/public/' . $candidate))) {
                    unlink(storage_path('app/public/' . $candidate));
                    break;
                }
            }
        }

        $report->delete();

        return redirect()->route('reports.index')->with('success', 'Report deleted.');
    }
}
