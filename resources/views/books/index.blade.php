@extends("books.layouts")

@section("content")
<h3>All Books</h3>
<a class="button" href="{{ route("books.create") }}">➕ Add Book</a>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th width="150"></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($books as $b )
        <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->title }}</td>
            <td>{{ $b->author }}</td>
            <td>
                <a href="{{ route("books.show", $b->id) }}" class="button">View</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection