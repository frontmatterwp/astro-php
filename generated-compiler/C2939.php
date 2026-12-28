<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2939 {
public static function f2939($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 312; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C2938::f2938(($l3 + 12) & 0xFFFFFFFF, $l0, ($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t5)[1], $l2);
do {
$t6 = $l3 + 28; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l0 = ord($__astroCompiler_M[$t6]);
$t7 = ($l0 === 2);
if ($t7) { break 1; }
$t8 = $l3 + 20; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l3 + 64; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l3 + 12; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l3 + 56; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l2 + 308; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = C2940::f2940($l4);
$t16 = $l3 + 76; $t17 = $t15; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 72; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3 + 48; $t21 = 0; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = C2934::f2934(($l3 + 48) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, $l7, $l0 & 1, $l6, $l5, $l2);
$t23 = $l1 + 4; $t24 = $t22; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; $t26 = 15; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1099792);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
