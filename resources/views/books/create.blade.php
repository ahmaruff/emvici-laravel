@extends("books.layouts")

@section("content")
<h3>Create Book</h3>

<form method="POST" action="{{ route("books.store")  }}">
    @csrf
    <div>
        <label>Title</label><br>
        <input class="text-input" type="text" name="title">
    </div>

    <br>

    <div>
        <label>Author</label><br>
        <input class="text-input" type="text" name="author">
    </div>

    <br>

    <button class="button" type="submit">Save</button>
    <a class="button" href="{{route('books.index')  }}">Cancel</a>
</form>
@endsection