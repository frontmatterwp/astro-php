<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1699 {
public static function f1699($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 308; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 308; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C1554::f1554($l2, 240, $l1);
do {
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 1; }
C1557::f1557($l0, $l3, $l2);
} while (false);
do {
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 1; }
$t9 = $l2 + 340; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (unpack('V', $__astroCompiler_M, $t9)[1]); $t11 = 241; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C1594::f1594($l0, unpack('V', $__astroCompiler_M, $t12)[1], $l2);
} while (false);
$t13 = $l2 + 340; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (unpack('V', $__astroCompiler_M, $t13)[1]); $t15 = 242; if ($t14 < 0 || $t14 + 2 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255);
$t16 = $l1 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C1595::f1595($l0, unpack('V', $__astroCompiler_M, $t16)[1], $l2);
do {
$t17 = $l1 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) === 0);
if ($t18) { break 1; }
$t19 = $l2 + 340; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = (unpack('V', $__astroCompiler_M, $t19)[1]); $t21 = 243; if ($t20 < 0 || $t20 + 2 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255);
$t22 = $l1 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C1596::f1596($l0, unpack('V', $__astroCompiler_M, $t22)[1], $l2);
} while (false);
$t23 = $l2 + 308; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 340; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 340; $t27 = ((unpack('V', $__astroCompiler_M, $t25)[1]) + 4294967288) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
return;
} while (false);
C11809::f11809(1095856);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
