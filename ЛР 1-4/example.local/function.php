<?php

function calculateQ($x, $y){
    $Q = 2.8 * sin($x) + abs($y);
    return $Q;
}

?>