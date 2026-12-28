<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1368 {
public static function f1368($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 255;
$l4 = 0;
do {
$t0 = $l2 + 34; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$l3 = 255;
do {
$t3 = $l2 + 32; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 255);
if ($t4) { break 1; }
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$l6 = ($l2 + 16) & 0xFFFFFFFF;
$t6 = $l5 + 352; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C1316::f1316(($l5 + 104) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t6)[1]);
$t7 = $l2 + 33; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ord($__astroCompiler_M[$t7]);
if ($t8) { break 2; }
$l3 = 12;
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C3179::f3179(unpack('V', $__astroCompiler_M, $t9)[1], $l5);
$t11 = C2657::f2657($l6, 22, $t10, $l5);
$l4 = $t11;
break 2;
} while (false);
$t12 = $l2 + 33; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ord($__astroCompiler_M[$t12]);
if ($t13) { break 1; }
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l2 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l2; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ord($__astroCompiler_M[$t15]);
if ($t16) { break 1; }
$t17 = $l2; $t18 = 1; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = C2820::f2820(((unpack('V', $__astroCompiler_M, $t19)[1]) + 28) & 0xFFFFFFFF);
$l4 = $t20;
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l2 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l2 + 352; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C1316::f1316(($l2 + 104) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t22)[1]);
$l3 = 12;
$t23 = C3180::f3180($l2);
$t24 = C2657::f2657($l4, 22, $t23, $l2);
$l4 = $t24;
} while (false);
$t25 = $l0 + 4; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = $l3; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
