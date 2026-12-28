<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6402 {
public static function f6402($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0 + 40; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 40; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = C6409::f6409(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = C6410::f6410(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = C6361::f6361(($l0 + 32) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l0 + 41; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 41; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t9])) !== (ord($__astroCompiler_M[$t10])));
if ($t11) { break 1; }
$t12 = $l0 + 42; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 42; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t12])) !== (ord($__astroCompiler_M[$t13])));
if ($t14) { break 1; }
$t15 = $l0 + 43; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 43; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t15])) !== (ord($__astroCompiler_M[$t16])));
if ($t17) { break 1; }
$t18 = $l0 + 44; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 44; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t18])) !== (ord($__astroCompiler_M[$t19])));
if ($t20) { break 1; }
$t21 = $l0 + 45; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = $l1 + 45; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t21])) !== (ord($__astroCompiler_M[$t22])));
if ($t23) { break 1; }
$t24 = $l1 + 46; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 46; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l2 = (int)(((ord($__astroCompiler_M[$t24])) === (ord($__astroCompiler_M[$t25]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
