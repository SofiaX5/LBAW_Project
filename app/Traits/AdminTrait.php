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

    public function blockUser($user){
        if (!$user) return redirect()->back()
                                        ->with('error', 'User already deleted.');
        if ($user->blocked) return redirect()->back()
                                        ->with('error', 'User already blocked.');

        $user->blocked = true;
        $user->save();

        return redirect()->back()
                    ->with('success', 'User blocked with success.');
    }

    public function unblockUser($user){
        if (!$user) return redirect()->back()
                                        ->with('error', 'User already deleted.');
        if (!$user->blocked) return redirect()->back()
                                        ->with('error', 'User already unblocked.');

        $user->blocked = false;
        $user->save();

        return redirect()->back()
                    ->with('success', 'User unblocked with success.');
    }
}