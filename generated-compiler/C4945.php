<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4945 {
public static function f4945($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 123);
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$l6 = ($l0 + 8) & 0xFFFFFFFF;
C6306::f6306(($l3 + 16) & 0xFFFFFFFF, $l6);
do {
do {
$t1 = $l1 + 352; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l0 === 0);
if ($t2) { break 1; }
$l7 = ($l1 + 340) & 0xFFFFFFFF;
$t3 = $l3 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 48; $t5 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 340; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l0 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 40; $t8 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 32; $t10 = ($l0 + 8) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 344; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l3 + 36; $t13 = ((($l0 + (unpack('V', $__astroCompiler_M, $t11)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l3 + 24; $t16 = ((unpack('P', $__astroCompiler_M, $t14)[1]) ^ -1) & -9187201950435737472; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C4946::f4946(($l3 + 8) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l0 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = ($l0 === 0);
if ($t18) { break 2; }
$t19 = $l0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l0 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l0 <= $l5);
if ($t20) { continue 1; }
$t21 = ($l0 >= $l8);
if ($t21) { continue 1; }
break;
}
$t22 = $l3 + 60; $t23 = $l0; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C4696::f4696(($l3 + 24) & 0xFFFFFFFF, $l7, ($l3 + 60) & 0xFFFFFFFF);
$t24 = $l3 + 24; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((unpack('V', $__astroCompiler_M, $t24)[1]) === 4294967295);
if ($t25) { break 2; }
$t26 = $l3 + 32; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l0 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l3 + 72; $t28 = $l0; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 24; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l3 + 64; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l3 + 68; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C4819::f4819($l1, unpack('V', $__astroCompiler_M, $t32)[1], $l0);
C292::f292(($l3 + 64) & 0xFFFFFFFF);
C4745::f4745($l1);
} while (false);
C5201::f5201($l4, 1140580, 3);
C4759::f4759($l6, $l1, 1, 0);
C4747::f4747($l4, 125);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1140412);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
