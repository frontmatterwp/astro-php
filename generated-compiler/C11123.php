<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11123 {
public static function f11123($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l3 = 0;
$l4 = 0;
$l3 = ($l0 + 4294967284) & 0xFFFFFFFF;
$l0 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = ($l2 !== $l0);
if ($t0) { break 1; }
$l0 = $l2;
break 3;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 12) & 0xFFFFFFFF;
$t1 = C11124::f11124($l3, $l1);
$l4 = $t1;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$t2 = $l4;
if ($t2) { continue 1; }
break;
}
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
} while (false);
return (int)(($l0 >= $l2));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
