<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; // Import PDF Facade
use Carbon\Carbon; // Import Carbon for date logic

class BillController extends Controller
{
    // 1. Show the list of bills
    public function index()
    {
        $bills = Bill::where('user_id', Auth::id())->get();
        return view('bills.index', compact('bills'));
    }

    // 2. Show the form to add a new bill
    public function create()
    {
        return view('bills.create');
    }

    // 3. Save the bill to MySQL
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required',
            'amount' => 'required|numeric',
            'due_date' => 'required|date',
        ]);

        Bill::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => 'Pending',
        ]);

        return redirect()->route('bills.index')->with('success', 'Bill added successfully!');
    }

    // 4. Mark bill as paid
    public function markPaid(Bill $bill)
    {
        if ($bill->user_id !== auth()->id()) {
            abort(403);
        }

        $bill->update(['status' => 'Paid']);
        return back()->with('success', 'Bill marked as paid!');
    }

    // 5. Generate Monthly PDF Report
    public function downloadReport()
    {
        $userId = auth()->id();
        $now = Carbon::now();

        // Fetch bills for the current month
        $bills = Bill::where('user_id', $userId)
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->get();

        $totalAmount = $bills->sum('amount');
        $user = auth()->user();

        // Load the PDF view
        $pdf = Pdf::loadView('bills.report_pdf', compact('bills', 'totalAmount', 'user'));

        return $pdf->download('Utility_Report_' . $now->format('M_Y') . '.pdf');
    }
}