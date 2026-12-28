<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10283 {
public static function f10283($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l2 = 0;
do {
$t0 = C11156::f11156($l0, $l1);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C11156::f11156(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = C11156::f11156(($l0 + 32) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = C11156::f11156(($l0 + 48) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
$l2 = $t6;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
