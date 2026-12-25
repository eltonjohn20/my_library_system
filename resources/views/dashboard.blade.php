@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1>Dashboard</h1>
    <div class="grid">
        <article>Total books<h2>{{ $total }}</h2></article>
        <article>Available<h2>{{ $total - $borrowed }}</h2></article>
        <article>Borrowed<h2>{{ $borrowed }}</h2></article>
        <article>Overdue<h2>{{ $overdue->count() }}</h2></article>
    </div>
    <h3>Overdue books</h3>
    <ul>
        @forelse ($overdue as $loan)
            <li>{{ $loan->book->title }}: {{ $loan->borrower_name }}, {{ $loan->daysLate() }} day(s), PHP {{ $loan->fine() }}</li>
        @empty
            <li>Walang overdue.</li>
        @endforelse
    </ul>
    <h3>Books per category</h3>
    <ul>
        @foreach ($categories as $category)
            <li>{{ $category->name }}: {{ $category->books_count }}</li>
        @endforeach
    </ul>
@endsection
