<?php
namespace App\Http\Controllers;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::latest()->get();
        return view('admin.reports.index', compact('reports')); 
    }

    public function publicIndex()
    {
    $reports = Report::latest()->get(); 
    return view('landing.reports-public', compact('reports'));
    }

    public function create()
    {
        return view('admin.reports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10000', 
        ]);

        $path = $request->file('file')->store('public/reports');

        Report::create(['title' => $request->title, 'description' => $request->description, 'file_path' => $path]);

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil diunggah.');
    }
    
    public function edit(Report $report)
    {
        return view('admin.reports.edit', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        $request->validate([
            'title' => 'required', 
            'description' => 'nullable', 
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5000',
        ]);

        if ($request->hasFile('file')) {
            Storage::delete($report->file_path);
            $path = $request->file('file')->store('public/reports');
        } else {
            $path = $report->file_path;
        }

        $report->update(['title' => $request->title, 'description' => $request->description, 'file_path' => $path,]);

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Report $report)
    {
        Storage::delete($report->file_path);
        $report->delete();
        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dihapus.');
    }
}