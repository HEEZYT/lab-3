<?php
require __DIR__ . '/vendor/autoload.php';

use LabComposer\Hello;
use LabComposer\TimeApp;
use LabComposer\MathApp;

$hello = new Hello();
echo "<h2>Hello App</h2>";
echo "<p>" . $hello->say("Студент") . "</p>";
echo "<p>" . $hello->say("Викладач") . "</p>";

$timeApp = new TimeApp();
echo "<h2>Time App</h2>";
echo "<p>Зараз: " . $timeApp->now() . "</p>";

$math = new MathApp();
echo "<h2>Math App</h2>";
echo "Сума 5 + 7 = " . $math->sum(5, 7) . "<br>";
echo "Факторіал 5 = " . $math->factorial(5) . "<br>";
?>