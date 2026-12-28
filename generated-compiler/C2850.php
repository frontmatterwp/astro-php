<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2850 {
public static function f2850($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C2611::f2611($l0);
$t0 = $l0; $t1 = 17179869188; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
do {
do {
$t2 = $l0 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = unpack('V', $__astroCompiler_M, $t2)[1];
if ($t3) { break 1; }
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C1498::f1498(unpack('V', $__astroCompiler_M, $t4)[1], ($l0 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = ($l0 + 20) & 0xFFFFFFFF;
$t5 = C1193::f1193($l0, $l2);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
do {
$t7 = $l0 + 32; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l0 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l3 === $l4);
if ($t9) { break 1; }
C3055::f3055($l0, (($l3 - $l4) & 0xFFFFFFFF) >> (3 & 31));
$t10 = C1193::f1193($l0, $l2);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
} while (false);
C3189::f3189(($l1 + 20) & 0xFFFFFFFF, $l2);
$t12 = $l1 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 12; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 24; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 4; $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 8; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l1 + 16; $t22 = ($l2 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
do {
$t23 = ($l3 === 0);
if ($t23) { break 1; }
C3055::f3055($l0, $l3);
$t24 = C1193::f1193($l0, ($l1 + 4) & 0xFFFFFFFF);
} while (false);
C1333::f1333(($l1 + 4) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
