<h1>Edit Quiz</h1>

<form action="{{ route('quizzes.update', $quiz->ID) }}" method="POST" enctype="multipart/form-data">
    @csrf
    Number:<br>
    <input type="text" name="Number" value="{{ $quiz->Number }}"><br><br>

    Name:<br>
    <input type="text" name="Name" value="{{ $quiz->Name }}"><br><br>

    Image:<br>
    <input type="file" name="Image"><br><br>

    @if($quiz->Image)
        <img src="/uploads/{{ $quiz->Image }}" width="100">
    @endif
    <br><br>

    <button type="submit">Update</button>
</form>
