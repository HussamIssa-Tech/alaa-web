<h1>Add New Quiz</h1>

<form action="{{ route('quizzes.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    Number:<br>
    <input type="text" name="Number"><br><br>

    Name:<br>
    <input type="text" name="Name"><br><br>

    Image:<br>
    <input type="file" name="Image"><br><br>

    <button type="submit">Save</button>
</form>
