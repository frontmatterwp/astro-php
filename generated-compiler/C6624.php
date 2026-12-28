<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6624 {
public static function f6624($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = C6409::f6409(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C6276::f6276(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = C6280::f6280(($l0 + 32) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = $l1 + 36; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
do {
$t7 = $l0 + 36; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$t9 = ($l3 === 0);
if ($t9) { break 3; }
$t10 = C6287::f6287($l4, $l3);
$t11 = $t10;
if ($t11) { break 2; }
break 3;
} while (false);
$t12 = $l3;
if ($t12) { break 2; }
} while (false);
$t13 = $l0 + 44; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 44; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t13])) !== (ord($__astroCompiler_M[$t14])));
if ($t15) { break 1; }
$t16 = $l1 + 45; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 45; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t16])) !== (ord($__astroCompiler_M[$t17])));
if ($t18) { break 1; }
$t19 = $l0 + 46; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = $l1 + 46; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t19])) !== (ord($__astroCompiler_M[$t20])));
if ($t21) { break 1; }
$t22 = $l0 + 47; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = $l1 + 47; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l2 = (int)(((ord($__astroCompiler_M[$t22])) === (ord($__astroCompiler_M[$t23]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
