<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10258 {
public static function f10258($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l2 = 0;
do {
$t0 = C11196::f11196($l0, $l1);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C10259::f10259(($l0 + 20) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = C9829::f9829(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t4;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
