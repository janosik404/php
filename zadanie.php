<!-- pobiór danych z formularza -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label for="name">Imie</label>
        <input type="text" id="name" name="name"><br>
        <label for="nazwsko">Nazwisko</label>
        <input type="text" id="naz" name="naz"><br>
        <label for="tel">Nr. telefonu</label>
        <input type="text" id="tel" name="tel"><br>
        <label for="email">Email</label>
        <input type="email" id="email" name="email"><br>
        <label for="wiad">Wiadomość</label>
            <textarea name="wiad" id="wiad"></textarea>
        <button type="submit">prześlij</button>
    </form>
    <style>
        body{
            background-color: lightblue;
        }
        form{
            background-color: white;
            border: 2px solid gray;
            padding: 3em;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

    </style>
</body>
</html>
<?php
// $name = trim($_POST['name']);
// $nazwisko = trim($_POST['naz']);
// $tel = trim($_POST['tel']);
// $email = trim($_POST['email']);
// echo "pobrane informacje: <br>";
// echo "Imie: $name <br>";
// echo "Nazwisko: $nazwisko <br>";
// echo "Nr. telefonu: $tel <br>";
// echo "E-mail: $email <br>";
$info =[ 
    'imie' => trim($_POST['name']),
    'nazwisko' =>  trim($_POST['naz']),
    'tel' => trim($_POST['tel']),
    'email' => trim($_POST['email']),
    'wiadomosc' => trim($_POST['wiad'])
];
print_r($info);

?>