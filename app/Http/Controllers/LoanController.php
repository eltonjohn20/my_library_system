<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with('book')
            ->orderByRaw('returned_at is not null')
            ->orderBy('due_at')
            ->paginate(10);
        return view('loans.index', compact('loans'));
    }

    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'due_at' => 'required|date|after_or_equal:today',
        ]);
        if ($book->activeLoan()->exists()) {
            return back()->with('error', 'Nakahiram pa ang librong ito.');
        }
        $book->loans()->create($data + ['borrowed_at' => today()]);
        return redirect()->route('loans.index')->with('success', 'Book borrowed.');
    }

    public function giveBack(Loan $loan)
    {
        if (! $loan->returned_at) {
            $loan->update(['returned_at' => today()]);
        }
        return back()->with('success', 'Book returned. Fine: PHP ' . $loan->fine());
    }
}
