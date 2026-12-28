<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7320 {
public static function f7320($l0, $l1, $l2) {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 2; }
C7252::f7252(($l3 + 16) & 0xFFFFFFFF, $l4);
$t2 = $l1 + 984; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t3 = $l3 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l6 > $l1);
if ($t4) { break 3; }
$t5 = $l3 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$l5 = ((($l5 << (5 & 31)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l7 = $l6 & 134217727;
$l6 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l16 = __add64((unpack('P', $__astroCompiler_M, $t7)[1]), $l12);
$t8 = ($l2 > (($l16 & 0xFFFFFFFF)));
if ($t8) { break 2; }
$l7 = $l6;
} while (false);
C7250::f7250(($l3 + 8) & 0xFFFFFFFF, $l4);
do {
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l7 >= $l1);
if ($t10) { break 1; }
$l8 = __add64($l15, $l8);
$l9 = __add64($l14, $l9);
$l10 = __add64($l13, $l10);
$l11 = __add64($l12, $l11);
$l2 = ($l2 - (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t11 = $l3 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (((unpack('V', $__astroCompiler_M, $t11)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + 8) & 0xFFFFFFFF;
continue 4;
} while (false);
C11779::f11779($l7, $l1, 1197256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l5 + 4294967264) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t13 = $l1; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l15 = __add64((unpack('P', $__astroCompiler_M, $t13)[1]), $l15);
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l14 = __add64((unpack('P', $__astroCompiler_M, $t14)[1]), $l14);
$t15 = $l1 + 16; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l13 = __add64((unpack('P', $__astroCompiler_M, $t15)[1]), $l13);
$l12 = $l16;
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7271::f7271(($l3 + 24) & 0xFFFFFFFF, $l4);
$t16 = $l3 + 24; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l3 + 28; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l5 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l0 + 32; $t19 = $l11; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l0 + 24; $t21 = $l10; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l0 + 16; $t23 = $l9; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l0 + 8; $t25 = $l8; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l0 + 4; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11770::f11770(0, $l6, $l1, 1196112);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
