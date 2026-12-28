<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6453 {
public static function f6453($l0, $l1) {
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
$l3 = ord($__astroCompiler_M[$t1]);
$t2 = ($l3 === 255);
if ($t2) { break 1; }
$t3 = (($l2 & 255) === 255);
if ($t3) { break 1; }
$t4 = C6435::f6435(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t5 = $t4;
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = (($l2 & $l3) !== 255);
if ($t6) { break 2; }
} while (false);
$l2 = 0;
do {
$t7 = C6429::f6429(($l0 + 44) & 0xFFFFFFFF, ($l1 + 44) & 0xFFFFFFFF);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = C6273::f6273(($l0 + 76) & 0xFFFFFFFF, ($l1 + 76) & 0xFFFFFFFF);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 84; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 84; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l2 = (int)(((ord($__astroCompiler_M[$t11])) === (ord($__astroCompiler_M[$t12]))));
} while (false);
$s0 = $l2;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
