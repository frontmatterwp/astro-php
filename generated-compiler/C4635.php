<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4635 {
public static function f4635($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
$t1 = $l3 + 18; $t2 = $l2; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255);
do {
$t3 = (($l2 & 65535) === 0);
if ($t3) { break 1; }
$t4 = $l3 + 36; $t5 = 0; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l3 + 34; $t7 = $l2; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = $l3 + 32; $t9 = $l2; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$t10 = $l3 + 24; $t11 = 17; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l3 + 20; $t13 = 1117188; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l2 = 2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
C4657::f4657(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t14 = $l3 + 8; if ($t14 < 0 || $t14 + 2 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14]) | (ord($__astroCompiler_M[$t14 + 1]) << 8))) & 1;
if ($t15) { continue 1; }
break;
}
do {
$t16 = $l2;
if ($t16) { break 1; }
$t17 = $l3 + 44; $t18 = 110; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 40; $t20 = ($l3 + 18) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C3967::f3967(($l3 + 20) & 0xFFFFFFFF, 1077272, ($l3 + 40) & 0xFFFFFFFF);
$t21 = C7058::f7058($l0, ($l3 + 20) & 0xFFFFFFFF);
$l0 = $t21;
break 3;
} while (false);
$t22 = $l3 + 44; $t23 = 110; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 40; $t25 = ($l3 + 18) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C3967::f3967(($l3 + 20) & 0xFFFFFFFF, 1050496, ($l3 + 40) & 0xFFFFFFFF);
$t26 = C7058::f7058($l0, ($l3 + 20) & 0xFFFFFFFF);
$l0 = $t26;
break 2;
} while (false);
$t27 = C6882::f6882($l0, 1135552, 30);
$l0 = $t27;
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
