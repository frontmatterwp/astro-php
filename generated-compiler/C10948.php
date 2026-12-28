<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10948 {
public static function f10948($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($l0 + 4294967284) & 0xFFFFFFFF;
$l0 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l0;
$t0 = ($l2 === $l4);
if ($t0) { break 2; }
$l0 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 12) & 0xFFFFFFFF;
$t1 = C11118::f11118($l3, $l1);
$l5 = $t1;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$t2 = $l5;
if ($t2) { continue 1; }
break;
}
} while (false);
return (int)(($l4 >= $l2));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
