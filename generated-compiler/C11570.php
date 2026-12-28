<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11570 {
public static function f11570($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (((((unpack('V', $__astroCompiler_M, $t2)[1]) + $l3) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l4 = (int)(((ord($__astroCompiler_M[$t3])) !== 47));
} while (false);
do {
do {
do {
do {
do {
$t4 = ($l2 === 0);
if ($t4) { break 1; }
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) === 47);
if ($t6) { break 2; }
} while (false);
do {
do {
$t7 = $l4;
if ($t7) { break 1; }
$l4 = $l3;
break 2;
} while (false);
do {
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) !== $l3);
if ($t9) { break 1; }
C11530::f11530($l0, $l3, 1, 1, 1);
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
} while (false);
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t11 = $l0 + 8; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (((unpack('V', $__astroCompiler_M, $t13)[1]) + $l3) & 0xFFFFFFFF); $t15 = 47; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
} while (false);
$t16 = $l0; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ($l2 > (((unpack('V', $__astroCompiler_M, $t16)[1]) - $l4) & 0xFFFFFFFF));
if ($t17) { break 2; }
$t18 = $l2;
if ($t18) { break 3; }
break 4;
} while (false);
$l4 = 0;
$t19 = $l0 + 8; $t20 = 0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ($l2 <= (unpack('V', $__astroCompiler_M, $t21)[1]));
if ($t22) { break 2; }
} while (false);
C11530::f11530($l0, $l4, $l2, 1, 1);
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
} while (false);
$t24 = ($l2 === 0);
if ($t24) { break 1; }
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t25)[1]) + $l4) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t26 = $l0 + 8; $t27 = ($l4 + $l2) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
