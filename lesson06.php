<?php
$n = 5;

for ($i = 1; $i <= $n; $i++) {

    for ($s = 0; $s < $n - $i; $s++) echo '*';
    for ($d = $n; $d >= $n - $i + 1; $d--) echo $d;
    for ($a = $n - $i + 2; $a <= $n; $a++) echo $a;

    echo PHP_EOL;
}
