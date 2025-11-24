<h1>All Quizzes</h1>
<a href="{{ route('quizzes.create') }}">Add New Quiz</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Number</th>
    <th>Name</th>
    <th>Image</th>
    <th>Actions</th>
</tr>

@foreach($quizzes as $quiz)
<tr>
    <td>{{ $quiz->ID }}</td>
    <td>{{ $quiz->Number }}</td>
    <td>{{ $quiz->Name }}</td>
    <td>
        @if($quiz->Image)
            <img src="/uploads/{{ $quiz->Image }}" width="80">
        @endif
    </td>
    <td>
        <a href="{{ route('quizzes.edit', $quiz->ID) }}">Edit</a> |
        <a href="{{ route('quizzes.delete', $quiz->ID) }}">Delete</a>
    </td>
</tr>
@endforeach
</table>
