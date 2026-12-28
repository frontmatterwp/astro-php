<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6792 {
public static function f6792($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 28; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = C6410::f6410(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = C6287::f6287(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = $l0 + 29; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 29; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t7])) !== (ord($__astroCompiler_M[$t8])));
if ($t9) { break 1; }
$t10 = $l0 + 30; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 30; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t10])) !== (ord($__astroCompiler_M[$t11])));
if ($t12) { break 1; }
$t13 = $l0 + 31; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 31; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l2 = (int)(((ord($__astroCompiler_M[$t13])) === (ord($__astroCompiler_M[$t14]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
