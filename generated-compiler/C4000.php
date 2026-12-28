<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4000 {
public static function f4000($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
$t0 = (($l3 & 65536) !== 0);
if ($t0) { break 1; }
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1 + 48; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$l6 = ((unpack('V', $__astroCompiler_M, $t1)[1]) - $l5) & 0xFFFFFFFF;
$l7 = ((__shru64($l2, 32)) & 0xFFFFFFFF);
$l1 = ($l2 & 0xFFFFFFFF);
$l8 = (($l3 & 0xFFFFFFFF)) & 255;
$t3 = ($l8 === 160);
if ($t3) { break 2; }
$t4 = ($l8 !== 166);
if ($t4) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$t5 = $l4 + 16; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 1; }
$t9 = C736::f736(($l1 + 16) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF);
$l3 = $t9;
$t10 = $l4 + 20; $t11 = ($l4 + 16) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 28; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l2 = __mul64(((__shru64($l3, 25)) & 127), 72340172838076673);
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
$l7 = $l5 & (($l3 & 0xFFFFFFFF));
$t15 = $l4 + 24; $t16 = ($l4 + 20) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l1 = unpack('V', $__astroCompiler_M, $t17)[1];
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t18 = (($l1 + $l7) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$l9 = unpack('P', $__astroCompiler_M, $t18)[1];
$l3 = $l9 ^ $l2;
$l3 = (($l3 ^ -1) & (__add64($l3, -72340172838076673))) & -9187201950435737472;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = ($l3 === 0);
if ($t19) { break 2; }
$l6 = ((((((__ctz64($l3)) & 0xFFFFFFFF)) >> (3 & 31)) + $l7) & 0xFFFFFFFF) & $l5;
$t20 = C3688::f3688(($l4 + 24) & 0xFFFFFFFF, $l6);
$t21 = $t20;
if ($t21) { break 7; }
$l3 = (__add64($l3, -1)) & $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = (((int)(((($l9 & ($l9 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t22) { break 2; }
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l7 = (($l7 + $l8) & 0xFFFFFFFF) & $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11812::f11812(1136759, 22, 1116828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
} while (false);
C3087::f3087(($l4 + 8) & 0xFFFFFFFF, $l5, $l6, $l1, $l7, 1116812);
$t23 = $l4 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l4 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l7 = unpack('V', $__astroCompiler_M, $t24)[1];
break 2;
} while (false);
$l7 = ($l1 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$t25 = (($l7 + 4294967292) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = (($l7 + 4294967288) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l7 = unpack('V', $__astroCompiler_M, $t26)[1];
} while (false);
$t27 = $l0; $t28 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 4; $t30 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
