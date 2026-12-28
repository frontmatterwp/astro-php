<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5595 {
public static function f5595($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5426::f5426($l0, 89, $l1);
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 31);
if ($t1) { break 1; }
C5491::f5491($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
do {
$t2 = $l1 + 60; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 2);
if ($t3) { break 1; }
C5509::f5509($l0, ($l1 + 32) & 0xFFFFFFFF);
C5931::f5931(($l2 + 24) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t4 = $l2 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t4)[1]), 88);
$t5 = $l2 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l3 === 0);
if ($t6) { break 3; }
C5913::f5913($l0, $l4);
$l3 = ($l3 + 4294967208) & 0xFFFFFFFF;
$l4 = ($l4 + 88) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t7 = $l2 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t7)[1]), 88);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = ($l4 === 0);
if ($t9) { break 2; }
do {
do {
$t10 = $l1 + 72; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ord($__astroCompiler_M[$t10]);
if ($t11) { break 1; }
$l5 = 5;
$t12 = (($l3 + 84) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { break 2; }
} while (false);
$l5 = 4;
} while (false);
$t14 = $l0 + 321; $t15 = $l5; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
C5913::f5913($l0, $l3);
$l4 = ($l4 + 4294967208) & 0xFFFFFFFF;
$l3 = ($l3 + 88) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t16 = $l1 + 64; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l3 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l3 === 0);
if ($t17) { break 1; }
C5590::f5590($l0, $l3);
} while (false);
do {
do {
$t18 = $l0 + 322; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) !== 1);
if ($t19) { break 1; }
$t20 = $l2 + 36; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 32; $t23 = 89; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
C5591::f5591(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t24 = $l2 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l3 === 4294967295);
if ($t25) { break 2; }
$t26 = $l2 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 40; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 44; $t30 = $l4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
C5592::f5592(($l2 + 40) & 0xFFFFFFFF, $l0);
} while (false);
C5445::f5445($l0);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1153232);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
