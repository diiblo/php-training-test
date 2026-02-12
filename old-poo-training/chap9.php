<?php
include_once("movie.php");

$mov1 = new Movie('N0001', 'Lusso', 4.99);

echo $mov1->title.'<br>';
echo $mov1->convertion('Japan').'<br>';
echo $mov1->displayHeading('h1').'<br>';
echo $mov1->id.'<br>';
$mov1->rentalprice = -5;
echo $mov1::DISCOUNT;
echo $mov1;