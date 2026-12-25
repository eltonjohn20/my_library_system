<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'total' => Book::count(),
            'borrowed' => Loan::whereNull('returned_at')->count(),
            'overdue' => Loan::with('book')->whereNull('returned_at')
                ->whereDate('due_at', '<', today())->get(),
            'categories' => Category::withCount('books')->orderBy('name')->get(),
        ]);
    }
}
