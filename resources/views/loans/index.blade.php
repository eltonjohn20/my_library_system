@extends('layouts.app')
@section('title', 'Loans')
@section('content')
    <h1>Loans</h1>
    <div class="overflow-auto">
    <table>
        <tr><th>Book</th><th>Borrower</th><th>Due</th><th>Fine</th><th>Status</th></tr>
        @forelse ($loans as $loan)
            <tr>
                <td>{{ $loan->book->title }}</td>
                <td>{{ $loan->borrower_name }}</td>
                <td>{{ $loan->due_at->format('M d, Y') }}</td>
                <td>PHP {{ $loan->fine() }}</td>
                <td>
                    @if ($loan->returned_at)
                        Returned {{ $loan->returned_at->format('M d') }}
                    @else
                        <form method="POST" action="{{ route('loans.return', $loan) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Return</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Wala pang humihiram. Pumili ng libro sa Books page.</td></tr>
        @endforelse
    </table>
    </div>
    {{ $loans->links('pagination::bootstrap-4') }}
@endsection
