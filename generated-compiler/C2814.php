<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2814 {
public static function f2814($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 50);
if ($t1) { break 1; }
do {
do {
$t2 = $l0 + 69; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3) { break 1; }
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2815::f2815(($l3 + 16) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t4)[1], $l2);
$t5 = $l3 + 16; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 24; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = $l3 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C2816::f2816($l1, ord($__astroCompiler_M[$t5]), unpack('V', $__astroCompiler_M, $t6)[1], ord($__astroCompiler_M[$t7]), unpack('V', $__astroCompiler_M, $t8)[1], $l2);
break 2;
} while (false);
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l0 + 36) & 0xFFFFFFFF;
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
C2817::f2817(($l3 + 16) & 0xFFFFFFFF, $t10, ($l0 + 16) & 0xFFFFFFFF);
$t11 = $l3 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 352; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C2616::f2616(($l3 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t12)[1]);
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = C2818::f2818(ord($__astroCompiler_M[$t13]), unpack('V', $__astroCompiler_M, $t14)[1], $l4, unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1], $l2);
$t18 = $l1 + 12; $t19 = $t17; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 8; $t21 = 48; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1098260);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
