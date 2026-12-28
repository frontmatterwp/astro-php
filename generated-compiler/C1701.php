<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1701 {
public static function f1701($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 308; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 308; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C1554::f1554($l2, 244, $l1);
C1689::f1689($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
do {
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { break 1; }
$t7 = $l2 + 340; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]); $t9 = 245; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$t10 = $l1 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C1557::f1557($l0, unpack('V', $__astroCompiler_M, $t10)[1], $l2);
} while (false);
do {
$t11 = $l1 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 0);
if ($t12) { break 1; }
$t13 = $l2 + 340; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (unpack('V', $__astroCompiler_M, $t13)[1]); $t15 = 246; if ($t14 < 0 || $t14 + 2 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255);
$t16 = $l1 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C1594::f1594($l0, unpack('V', $__astroCompiler_M, $t16)[1], $l2);
} while (false);
$t17 = $l2 + 340; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = (unpack('V', $__astroCompiler_M, $t17)[1]); $t19 = 247; if ($t18 < 0 || $t18 + 2 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255);
$t20 = $l1 + 24; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C1595::f1595($l0, unpack('V', $__astroCompiler_M, $t20)[1], $l2);
do {
$t21 = $l1 + 28; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 1; }
$t23 = $l2 + 340; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = (unpack('V', $__astroCompiler_M, $t23)[1]); $t25 = 248; if ($t24 < 0 || $t24 + 2 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255);
$t26 = $l1 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C1596::f1596($l0, unpack('V', $__astroCompiler_M, $t26)[1], $l2);
} while (false);
$t27 = $l2 + 308; $t28 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 340; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l2 + 340; $t31 = ((unpack('V', $__astroCompiler_M, $t29)[1]) + 4294967288) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
return;
} while (false);
C11809::f11809(1095760);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
