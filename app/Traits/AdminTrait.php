<?php

namespace App\Traits;

use App\Models\Admin;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

trait AdminTrait
{
    public function solveReport(string $id){
        $report = Report::find($id);
        if (!$report) return redirect()->route('admin.reports.index')->with('error', 'Report not found.');      

        // Update report
        $report->status = 'Resolved';
        $report->admin_id = Auth::guard('admin')->id();
        $report->save();

        return redirect()
            ->route('admin.reports.show', $id)
            ->with('success', 'The report has been marked as resolved.');
    }
}