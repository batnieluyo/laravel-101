<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
@if($loggedIn)
    <p>{{ auth()->user()->id }}</p>
@endif

Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ad debitis distinctio enim expedita officiis optio voluptas! A alias at distinctio doloremque dolores, et facere laboriosam laudantium molestias quidem rerum, voluptates!
</body>
</html>