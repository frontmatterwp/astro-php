<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5136 {
public static function f5136($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l1 + 88; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 84; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$l5 = ($l4 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$l1 = ($l5 + 4294967272) & 0xFFFFFFFF;
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C5098::f5098(($l2 + 20) & 0xFFFFFFFF, $l4, 0, ((unpack('V', $__astroCompiler_M, $t4)[1]) + 1) & 0xFFFFFFFF);
$l1 = $l4;
$l6 = 0;
$l7 = 0;
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = (0 - $l6) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l1 === $l5);
if ($t5) { break 2; }
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l10 = unpack('V', $__astroCompiler_M, $t6)[1];
$l11 = ($l1 + 24) & 0xFFFFFFFF;
$l1 = $l11;
$t7 = ($l10 === $l8);
if ($t7) { continue 1; }
break;
}
do {
$l12 = $l9 ^ 4294967295;
$t8 = ($l12 > $l3);
if ($t8) { break 1; }
$t9 = ($l12 >= $l7);
if ($t9) { break 3; }
} while (false);
C11770::f11770($l7, $l9 ^ 4294967295, $l3, 1142744);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5127::f5127(($l2 + 8) & 0xFFFFFFFF, $l7, $l4, $l3, 1142712);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l13 = unpack('P', $__astroCompiler_M, $t10)[1];
$t11 = C661::f661(($l2 + 20) & 0xFFFFFFFF, $l8, 1142728);
$t12 = $t11; $t13 = $l13; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l2 + 20; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l2 + 28; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 8; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 4;
} while (false);
$l6 = (0 - $l9) & 0xFFFFFFFF;
$t20 = C661::f661(($l2 + 20) & 0xFFFFFFFF, $l8, 1142760);
$l1 = $t20;
$t21 = $l1 + 4; $t22 = (($l7 + $l9) & 0xFFFFFFFF) ^ 4294967295; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1; $t24 = ($l4 + (__mul32($l7, 24))) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l1 = $l11;
$l7 = $l12;
$l8 = $l10;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = $l0 + 8; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = 17179869184; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
