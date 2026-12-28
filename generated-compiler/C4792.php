<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4792 {
public static function f4792($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$l7 = ($l0 + 160) & 0xFFFFFFFF;
C4747::f4747($l7, 40);
do {
do {
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l8 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t1 = C4826::f4826($l0, $l8);
$t2 = $t1;
if ($t2) { break 2; }
} while (false);
$l9 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = ($l9 === $l8);
if ($t3) { break 2; }
C6306::f6306(($l6 + 8) & 0xFFFFFFFF, ($l3 + $l8) & 0xFFFFFFFF);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t4 = $l6 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C4826::f4826($l0, unpack('V', $__astroCompiler_M, $t4)[1]);
$t6 = ($t5 === 0);
if ($t6) { continue 1; }
break;
}
do {
$t7 = $l0 + 217; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ord($__astroCompiler_M[$t7]);
if ($t8) { break 1; }
$t9 = $l0 + 392; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 392; $t11 = ((unpack('V', $__astroCompiler_M, $t9)[1]) + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
C4869::f4869($l0, $l3, $l4, $l5);
break 3;
} while (false);
$t12 = ($l4 === 0);
if ($t12) { break 4; }
$l8 = ((($l4 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C4870::f4870($l3, $l0, $l8);
$t13 = ($l8 === 0);
if ($t13) { break 5; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
C4751::f4751($l0);
C4748::f4748($l0);
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t14 = $l0 + 217; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ord($__astroCompiler_M[$t14]);
if ($t15) { break 1; }
$t16 = $l0 + 392; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 392; $t18 = ((unpack('V', $__astroCompiler_M, $t16)[1]) + 1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
C4869::f4869($l0, $l3, $l4, $l5);
$t19 = C4783::f4783($l0, $l8);
$t20 = $t19;
if ($t20) { break 2; }
} while (false);
C4749::f4749($l0);
} while (false);
do {
$t21 = $l0 + 217; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ord($__astroCompiler_M[$t21]);
if ($t22) { break 1; }
$t23 = $l0 + 392; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 392; $t25 = ((unpack('V', $__astroCompiler_M, $t23)[1]) + 4294967295) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
C4745::f4745($l0);
} while (false);
C4747::f4747($l7, 41);
C4750::f4750($l0, $l1, $l2);
$__astroCompiler_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
