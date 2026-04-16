<?php

$data = getdate();
print_r($data);

$wday = $data['weekday'];

echo "Today is ".$wday."<br>";

// $bpg = new DateTime('1410-07-15');
// echo date("l", $bpg);


$zaStoDni = new DateTime();
$zaStoDni->modify('+100 day');
echo $zaStoDni->format('Y-m-d') . " / ";
//or
$zaStoDni = date_create();
date_modify($zaStoDni, '+100 day');
echo date_format($zaStoDni, 'Y-m-d')."<br>";

$zaMiesiac = date_create();
date_modify($zaMiesiac, '+1 month');
echo date_format($zaMiesiac, 'Y-m-d')."<br>";
?>