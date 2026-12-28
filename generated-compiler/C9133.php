<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9133 {
public static function f9133($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l1 = ($l1 + 4294967276) & 0xFFFFFFFF;
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + (__mul32($l4, 20))) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ((($l1 + 20) & 0xFFFFFFFF) === $l0);
if ($t2) { break 2; }
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) !== 4294967294);
if ($t4) { break 1; }
$t5 = (($l1 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 49);
if ($t6) { break 6; }
$t7 = (($l1 + 8) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = __f32((1.0) - (unpack('g', $__astroCompiler_M, $t7)[1]));
$l7 = 214748364798;
break 2;
} while (false);
C7438::f7438(($l3 + 4) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
C7446::f7446(($l3 + 16) & 0xFFFFFFFF, $l1);
do {
do {
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) !== 4294967295);
if ($t9) { break 1; }
$l7 = 4294967295;
break 2;
} while (false);
$t10 = $l3 + 16; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('P', $__astroCompiler_M, $t10)[1];
$t11 = $l3 + 24; $t12 = $l7; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = ((($l7 & 0xFFFFFFFF)) !== 49);
if ($t13) { break 5; }
$l7 = (((unpack('V', pack('g', (__f32((1.0) - (unpack('g', pack('V', (((__shru64($l7, 32)) & 0xFFFFFFFF))))[1])))))[1])) << (32 & 63)) | 49;
C9022::f9022(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$t14 = $l3 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = unpack('g', $__astroCompiler_M, $t14)[1];
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l8 = unpack('P', $__astroCompiler_M, $t15)[1];
} while (false);
$t16 = $l5; $t17 = $l7; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = (($l5 + 12) & 0xFFFFFFFF); $t19 = $l8; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = (($l5 + 8) & 0xFFFFFFFF); $t21 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
__stb($__astroCompiler_M, $t20, pack('g', $t21));
$l1 = ($l1 + 4294967276) & 0xFFFFFFFF;
$l5 = ($l5 + 20) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = (unpack('V', $__astroCompiler_M, $t22)[1]); $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1204335, 40, 1211244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1204335, 40, 1211152);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
