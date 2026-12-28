<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6384 {
public static function f6384($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l2 = 0;
do {
$t0 = C6385::f6385(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C6287::f6287(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = C6304::f6304(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$l2 = $t4;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
