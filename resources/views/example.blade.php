<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
<?php
$a = "Hola mundo!";
echo $a
?>

@php($b = "¡Hola mundo!")

{{ $a }}

@php($b = range(1,100))

@foreach($b as $num)
    <p>{{ $num }}</p>
@endforeach


Lorem ipsum dolor sit amet, consectetur adipisicing elit. A cupiditate ea, eum iusto odio quisquam quod rem tempora ullam voluptates. Animi atque consectetur earum id magni nisi quam quasi voluptatum!
</body>
</html>