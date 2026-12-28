<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6403 {
public static function f6403($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0 + 48; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 48; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = C6409::f6409(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = C6410::f6410(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = C6280::f6280(($l0 + 32) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = C6286::f6286(($l0 + 36) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 49; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 49; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t11])) !== (ord($__astroCompiler_M[$t12])));
if ($t13) { break 1; }
$t14 = $l0 + 50; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = $l1 + 50; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t14])) !== (ord($__astroCompiler_M[$t15])));
if ($t16) { break 1; }
$t17 = $l0 + 51; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = $l1 + 51; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t17])) !== (ord($__astroCompiler_M[$t18])));
if ($t19) { break 1; }
$t20 = $l0 + 52; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = $l1 + 52; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t20])) !== (ord($__astroCompiler_M[$t21])));
if ($t22) { break 1; }
$t23 = $l0 + 53; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = $l1 + 53; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t23])) !== (ord($__astroCompiler_M[$t24])));
if ($t25) { break 1; }
$t26 = $l0 + 54; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = $l1 + 54; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((ord($__astroCompiler_M[$t26])) !== (ord($__astroCompiler_M[$t27])));
if ($t28) { break 1; }
$t29 = $l0 + 55; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = $l1 + 55; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ((ord($__astroCompiler_M[$t29])) !== (ord($__astroCompiler_M[$t30])));
if ($t31) { break 1; }
$t32 = $l1 + 56; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 56; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l2 = (int)(((ord($__astroCompiler_M[$t32])) === (ord($__astroCompiler_M[$t33]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
