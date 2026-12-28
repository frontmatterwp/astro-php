<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1337 {
public static function f1337($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 40; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 32; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 28; $t10 = ((($l3 + $l0) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 24; $t12 = ($l3 + 8) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 16; $t14 = ($l4 ^ -1) & -9187201950435737472; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$l0 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = ($l0 === 0);
if ($t15) { break 2; }
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l1 + 8) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = (unpack('V', $__astroCompiler_M, $t16)[1]) & 1;
if ($t17) { break 2; }
$t18 = $l1 + 32; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 32; $t20 = ((unpack('V', $__astroCompiler_M, $t18)[1]) + 4294967072) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 24; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l0 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l1 + 24; $t23 = ($l0 + 8) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l1 + 16; $t26 = ((unpack('P', $__astroCompiler_M, $t24)[1]) ^ -1) & -9187201950435737472; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t27 = $l1 + 12; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l3 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l1 + 40; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l0 = ((unpack('V', $__astroCompiler_M, $t28)[1]) + 4294967295) & 0xFFFFFFFF;
$t29 = $l1 + 40; $t30 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 32; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C1338::f1338(((((unpack('V', $__astroCompiler_M, $t31)[1]) + (__mul32(((0 - $l3) & 0xFFFFFFFF), 28))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l1 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
