<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6307 {
public static function f6307($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
do {
do {
do {
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 255);
if ($t2) { break 1; }
$l3 = 0;
$t3 = (($l2 & 255) === 255);
if ($t3) { break 3; }
$t4 = C6308::f6308(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t5 = $t4;
if ($t5) { break 2; }
break 3;
} while (false);
$l3 = 0;
$t6 = (($l2 & 255) !== 255);
if ($t6) { break 2; }
} while (false);
$l3 = 0;
$t7 = C6286::f6286(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = C6286::f6286(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = C6304::f6304(($l0 + 32) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF);
$l3 = $t11;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
