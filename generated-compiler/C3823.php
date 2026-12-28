<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3823 {
public static function f3823($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 1) & 0xFFFFFFFF;
$t1 = $l2 + 28; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 60; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$l5 = $l3;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t4 = ($l4 >= $l5);
if ($t4) { break 1; }
$t5 = $l1 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$t6 = ($l8 === $l6);
if ($t6) { break 7; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t7 = $l8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l8 = ord($__astroCompiler_M[$t7]);
$t8 = $l8 + 1130240; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 0);
if ($t9) { continue 1; }
break;
}
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = ($l5 + 32) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l7 === 32);
if ($t10) { break 3; }
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$l6 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l6;
$t11 = $l8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l8 = ord($__astroCompiler_M[$t11]);
$t12 = $l8 + 1130240; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l7 = ($l5 + $l7) & 0xFFFFFFFF;
$t14 = $l1 + 56; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = (__s32((__s8_32($l8 & 255))) > __s32(4294967295));
if ($t16) { break 3; }
C3783::f3783(($l2 + 16) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $l1);
$t17 = $l2 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l7 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l2 + 16; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l3 = unpack('V', $__astroCompiler_M, $t18)[1];
break 5;
} while (false);
$l5 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t19 = ($l8 !== 92);
if ($t19) { break 1; }
C3785::f3785(($l2 + 8) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l7 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l2 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = unpack('V', $__astroCompiler_M, $t21)[1];
break 3;
} while (false);
$l7 = ($l7 - $l3) & 0xFFFFFFFF;
break 2;
} while (false);
$t22 = $l1 + 56; $t23 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l7 = ($l6 - $l3) & 0xFFFFFFFF;
} while (false);
$t24 = $l0 + 4; $t25 = $l7; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
