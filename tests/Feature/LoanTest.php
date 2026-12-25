<?php
namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanTest extends TestCase
{
    use RefreshDatabase;

    public function test_borrow_and_return(): void
    {
        $book = Book::create(['title' => 'Noli', 'author' => 'Rizal']);
        $this->actingAs(User::factory()->create())
            ->post(route('loans.store', $book), ['borrower_name' => 'Ana', 'due_at' => today()->addWeek()->toDateString()])
            ->assertSessionHas('success');
        $loan = $book->loans()->first();
        $this->patch(route('loans.return', $loan));
        $this->assertNotNull($loan->fresh()->returned_at);
    }
}
