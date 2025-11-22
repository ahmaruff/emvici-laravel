<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Books</title>
    <link rel="stylesheet" href="https://unpkg.com/98.css">
    <style>
        body { margin: 20px; background: #008080; }
        .window { width: 600px; margin: auto; }
        .content { padding: 10px; }
        .btn { margin-top: 10px; }
        table { width: 100%; }
    </style>
</head>
<body>
    <div class="window">
        <div class="title-bar">
            <div class="title-bar-text">Book Manager</div>
        </div>
        <div class="window-body content">
            @yield("content")
        </div>
    </div>
</body>
</html>