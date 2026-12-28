<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3288 {
public static function f3288($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = C6188::f6188($l1);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
do {
do {
$t2 = C6182::f6182($l4);
$l4 = $t2;
$t3 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
$t4 = ((($l5 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t4) { break 1; }
do {
$t5 = ($l5 === 7);
if ($t5) { break 1; }
$t6 = C5313::f5313(1111328, 110);
C2690::f2690($l2, $t6);
break 4;
} while (false);
$t7 = $l2 + 352; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C2616::f2616(($l3 + 8) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t7)[1]);
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 7);
if ($t9) { break 2; }
C11753::f11753(1094512, 40, 1111312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l2 + 352; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C2616::f2616(($l3 + 24) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t10)[1]);
$t11 = $l3 + 24; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = $l3 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C1393::f1393(($l3 + 16) & 0xFFFFFFFF, ord($__astroCompiler_M[$t11]), unpack('V', $__astroCompiler_M, $t12)[1]);
$t13 = $l3 + 16; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l2 = ord($__astroCompiler_M[$t13]);
$t14 = $l3 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l1 + 4; $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1; $t18 = $l2; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
break 2;
} while (false);
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l2 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l1; $t21 = 0; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
$t22 = $l1 + 4; $t23 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
