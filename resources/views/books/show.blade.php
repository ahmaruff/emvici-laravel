@extends("books.layouts")

@section("content")
<h3>Book Details</h3>

<p><strong>ID:</strong>{{ $book->id }}</p>
<p><strong>Title:</strong> {{ $book->title }}</p>
<p><strong>Author:</strong>{{ $book->author }}</p>
<br>
<a class="button" href="{{ route("books.edit", $book->id)}}">✏️ Edit</a>
<form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Delete this book?')">
    @csrf
    @method('DELETE')
    <button class="button" type="submit">🗑 Delete</button>
</form>

<br><br>

<a class="button" href="{{ route("books.index") }}">← Back</a>
@endsection