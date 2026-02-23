<!DOCTYPE html>
<html>
<head>
    <title>Formu lapa</title>
</head>
<body>
    <h1>Formu lapa</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <label>Name:</label><br>
        <input type="text" name="name"><br><br>

        <label>Email:</label><br>
        <input type="text" name="email"><br><br>

        <label>Feedback:</label><br>
        <textarea name="feedback"></textarea><br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>