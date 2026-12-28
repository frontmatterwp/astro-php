<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1005 {
public static function f1005($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l3 = 0;
$l2 = __mul32($l2, 12);
$l3 = ($l1 + 4294967284) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = $l2;
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l2 = ($l1 + 4294967284) & 0xFFFFFFFF;
$l3 = ($l3 + 12) & 0xFFFFFFFF;
$t1 = C664::f664($l3, $l0);
$t2 = ($t1 === 0);
if ($t2) { continue 1; }
break;
}
} while (false);
return (int)(($l1 !== 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
