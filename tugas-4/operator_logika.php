<?php
$a = 10;
$b = 5;

echo "== : " . ($a == $b ? 'true' : 'false') . "\n";
echo "!= : " . ($a != $b ? 'true' : 'false') . "\n";
echo "<  : " . ($a < $b ? 'true' : 'false') . "\n";
echo ">  : " . ($a > $b ? 'true' : 'false') . "\n";
echo "<= : " . ($a <= $b ? 'true' : 'false') . "\n";
echo ">= : " . ($a >= $b ? 'true' : 'false') . "\n";

$x = true;
$y = false;

echo "AND (&&) : " . ($x && $y ? 'true' : 'false') . "\n";
echo "OR (||)  : " . ($x || $y ? 'true' : 'false') . "\n";
echo "NOT (!)  : " . (!$x ? 'true' : 'false') . "\n";
?>
