<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9743 {
public static function f9743($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l6 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l7 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l9 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l7 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l10 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
$t7 = $l3;
if ($t7) { break 1; }
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l7 = ord($__astroCompiler_M[$t8]);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
$t10 = (($l6 & 255) === 255);
if ($t10) { break 1; }
C11463::f11463($l6, $l1);
} while (false);
$l7 = $l7 | $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9733::f9733($l5, $l1);
$t11 = $l5 + 1; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = $l5; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) ? (ord($__astroCompiler_M[$t11])) : 0) + 1214912; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l7 & (ord($__astroCompiler_M[$t13]));
if ($t14) { break 2; }
C11464::f11464(($l5 + 8) & 0xFFFFFFFF, $l1);
$t15 = $l5 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) === 4294967295);
if ($t16) { break 2; }
do {
$t17 = C9900::f9900(($l5 + 8) & 0xFFFFFFFF);
$l3 = $t17;
$t18 = (($l3 & 255) === 255);
if ($t18) { break 1; }
C11463::f11463($l3, $l1);
} while (false);
C9006::f9006(($l5 + 8) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l0; $t20 = 4294967295; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 4; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l4 + 8; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 12; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l4 + 16; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 20; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l0 + 28; $t31 = (((((($l9 - $l8) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF)) << (32 & 63)) | $l10; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
