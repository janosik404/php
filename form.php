<pre>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>kalkulator pola trójkąta</h1>
    <form action="post">
        <label>Podstawa a</label><input type="number" id="a">
        <label>Wysokość h</label><input type="number" id="h">
        <label>Podstawa b</label><input type="number" id="b">
        <label>Podstawa c</label><input type="number" id="c">
        <button type="submit" name="oblicz">Oblicz pole</button>
    </form>
    <div class="wynik"></div>
</body>
</html>
<?php
if (isset($_POST['oblicz'])){
    $a = $_POST['a'];
    $h = $_POST['h'];
    $b = $_POST['b'];
    $c = $_POST['c'];
}

 


?>