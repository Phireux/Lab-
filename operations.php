<?php
$a = 10;
$b = 5;

//Arithmetic Operators
echo "<strong>Arithmetic Operators</strong>:<br>";
echo "\$a + \$b = " . ($a + $b) . "<br>";
echo "\$a - \$b = " . ($a - $b) . "<br>";
echo "\$a * \$b = " . ($a * $b) . "<br>";
echo "\$a / \$b = " . ($a / $b) . "<br>";
echo "\$a % \$b = " . ($a % $b) . "<br><br><br>";

//Comparison Operators
echo "<strong>Comparison Operators:</strong><br>";
echo "\$a == \$b: " . ($a == $b ? 'true' : 'false') . "<br>";
echo "\$a != \$b: " . ($a != $b ? 'true' : 'false') . "<br>";
echo "\$a > \$b: " . ($a > $b ? 'true' : 'false') . "<br>";
echo "\$a < \$b: " . ($a < $b ? 'true' : 'false') . "<br>";
echo "\$a >= \$b: " . ($a >= $b ? 'true' : 'false') . "<br>";
echo "\$a <= \$b: " . ($a <= $b ? 'true' : 'false') . "<br><br><br>";

//Logical Operators
echo "<strong>Logical Operators:</strong><br>";
echo "(\$a > 0 && \$b > 0): " . (($a > 0 && $b > 0) ? 'true' : 'false') . "<br>";
echo "(\$a > 0 || \$b < 0): " . (($a > 0 || $b < 0) ? 'true' : 'false') . "<br>";
echo "!(\$a == \$b): " . (!($a == $b) ? 'true' : 'false') . "<br>";
?>
