<?php

include("AwardWinningMovie.php");

$awm = new AwardWinningMovie(10, "Alexa", 1580, "Best Picture");

echo $awm->recommend("Japan");
echo $awm->displayHeading("h1");