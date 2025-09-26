<?php

$rows = 6; 

echo "<pre>";

for ($i = 1; $i <= $rows; $i++) {

    for ($j = 1; $j <= $i; $j++) {
        echo "* ";
    }

    for ($space = 1; $space <= ($rows - $i) * 2; $space++) {
        echo " ";
    }

  
    for ($k = 1; $k <= ($rows - $i); $k++) {
        echo "  ";
    }
    for ($l = 1; $l <= $i; $l++) {
        echo "* ";
    }

    echo "<br>";
}

echo "</pre>";

?>
