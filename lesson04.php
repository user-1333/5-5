<?php

$n = 4;

for ($i = 1; $i <= $n; $i++) {

    for ($s = 0; $s < $n - $i; $s++) echo '*';
    for ($a = 1; $a <= $i; $a++) echo $a;
    for ($d = $i - 1; $d >= 1; $d--) echo $d;

    echo PHP_EOL;
}
