<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\BorrowExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function borrowReport(Request $request)
    {
        $query = Borrow::with('book', 'member.user');

        if ($request->filled('from')) {
            $query->whereDate('borrow_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('borrow_date', '<=', $request->to);
        }

        $borrows = $query->latest()->paginate(10);

        return view('reports.borrow', compact('borrows'));
    }
    public function borrowPdf()
{
    $borrows = Borrow::with('book', 'member.user')
        ->latest()
        ->get();

    $pdf = Pdf::loadView('reports.borrow_pdf', compact('borrows'));

    return $pdf->download('Borrow_Report.pdf');
}
public function borrowExcel()
{
    return Excel::download(new BorrowExport, 'Borrow_Report.xlsx');
}
}