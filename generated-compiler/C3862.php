<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3862 {
public static function f3862($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
do {
$t0 = $l0 + 220; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 1) & 0xFFFFFFFF;
$t3 = $l1 + 12; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 60; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t6 = ($l3 >= $l2);
if ($t6) { break 1; }
$t7 = $l0 + 52; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l2 + $l5) & 0xFFFFFFFF;
$t8 = ($l6 === $l4);
if ($t8) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t9 = $l6; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l6 = ord($__astroCompiler_M[$t9]);
$t10 = $l6 + 1131456; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { continue 1; }
break;
}
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t12 = $l0 + 56; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 64; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 48; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C3777::f3777(unpack('V', $__astroCompiler_M, $t14)[1], ($l4 - (unpack('V', $__astroCompiler_M, $t15)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t16);
break 8;
} while (false);
$l7 = ($l2 + 32) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = ($l5 === 32);
if ($t17) { break 3; }
$l6 = ($l2 + $l5) & 0xFFFFFFFF;
$l4 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = $l4;
$t18 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l6 = ord($__astroCompiler_M[$t18]);
$t19 = $l6 + 1131456; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 0);
if ($t20) { continue 1; }
break;
}
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = ($l2 + $l5) & 0xFFFFFFFF;
$t21 = $l0 + 56; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = ($l6 === 34);
if ($t23) { break 3; }
$t24 = ($l6 === 92);
if ($t24) { break 4; }
$t25 = C3775::f3775($l5, $l0);
break 6;
} while (false);
$l2 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t26 = $l0 + 56; $t27 = ($l5 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l5 = 160;
break 4;
} while (false);
$t28 = C3792::f3792($l0, ($l1 + 12) & 0xFFFFFFFF);
$l5 = $t28;
break 3;
} while (false);
$t29 = C4482::f4482($l0, 34);
$l5 = $t29;
break 2;
} while (false);
$l5 = 1;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
