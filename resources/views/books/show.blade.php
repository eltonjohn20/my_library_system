@extends('layouts.app')
@section('title', $book->title)
@section('content')
    <h1>{{ $book->title }}</h1>
    @if ($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="120">
    @endif
    <p>By {{ $book->author }}, {{ $book->year }}</p>
    <a href="{{ route('books.edit', $book) }}">Edit this book</a>

    @if ($book->activeLoan)
        <p>Borrowed by {{ $book->activeLoan->borrower_name }}, due {{ $book->activeLoan->due_at->format('M d, Y') }}.</p>
    @else
        <h3>Borrow this book</h3>
        <form method="POST" action="{{ route('loans.store', $book) }}">
            @csrf
            <label>Borrower name
                <input type="text" name="borrower_name" value="{{ old('borrower_name') }}" required>
            </label>
            @error('borrower_name') <small>{{ $message }}</small> @enderror
            <label>Due date
                <input type="date" name="due_at" value="{{ old('due_at', today()->addWeek()->toDateString()) }}" required>
            </label>
            @error('due_at') <small>{{ $message }}</small> @enderror
            <button type="submit">Borrow</button>
        </form>
    @endif
@endsection
