<?php
$number = $_GET["number"] ?? 0;

echo("=== Tabuada do $number ===<br>");
for ($i = 1; $i <= 10; $i++) {
    echo("$number x $i = " . $i * $number . "<br>");
}
echo("================<br>");
?>
