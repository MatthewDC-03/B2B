<!DOCTYPE html>
<html>
<head>
    <title>Cloudinary Test</title>
</head>
<body>
    <h1>Upload Test Image</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
        <img src="{{ session('url') }}" width="300">
        <p>URL: <a href="{{ session('url') }}" target="_blank">{{ session('url') }}</a></p>
    @endif

    <form method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="image" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>