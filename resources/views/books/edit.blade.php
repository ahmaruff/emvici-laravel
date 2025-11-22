@extends("books.layouts")

@section("content")
<h3>Edit Book - {{ $book->title }}</h3>

<form method="POST" action="{{ route("books.update", $book->id)  }}">
    @csrf
    @method("PUT")
    <div>
        <label>Title</label><br>
        <input class="text-input" type="text" name="title" value="{{ $book->title  }}">
    </div>

    <br>

    <div>
        <label>Author</label><br>
        <input class="text-input" type="text" name="author" value="{{ $book->author  }}">
    </div>

    <br>

    <button class="button" type="submit">Save</button>
    <a class="button" href="{{route('books.index')  }}">Cancel</a>
</form>
@endsection