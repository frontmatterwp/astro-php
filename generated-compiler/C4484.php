<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4484 {
public static function f4484($l0) {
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
$l8 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
do {
do {
do {
$t0 = $l0 + 212; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C7114::f7114(unpack('V', $__astroCompiler_M, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l0 + 56; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l0 + 52; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l2 === $l3);
if ($t5) { break 2; }
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l4 = ord($__astroCompiler_M[$t6]);
$t7 = ($l4 === 60);
if ($t7) { break 4; }
$t8 = ($l4 === 123);
if ($t8) { break 3; }
$t9 = $l0 + 60; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t10 = ($l5 >= $l2);
if ($t10) { break 1; }
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l2 + $l4) & 0xFFFFFFFF;
$t11 = ($l6 === $l3);
if ($t11) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t12 = $l6; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l6 = ord($__astroCompiler_M[$t12]);
$t13 = $l6 + 1130752; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 0);
if ($t14) { continue 1; }
break;
}
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t15 = $l0 + 56; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 6;
} while (false);
$l7 = ($l2 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = ($l4 === 32);
if ($t17) { break 3; }
$l6 = ($l2 + $l4) & 0xFFFFFFFF;
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l8;
$t18 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l6 = ord($__astroCompiler_M[$t18]);
$t19 = $l6 + 1130752; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 0);
if ($t20) { continue 1; }
break;
}
$l4 = ($l8 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t21 = $l0 + 56; $t22 = ($l2 + $l4) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 15; $t24 = $l6; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$l4 = 167;
$t25 = ($l6 === 60);
if ($t25) { break 7; }
$t26 = ($l6 === 123);
if ($t26) { break 7; }
$t27 = C3788::f3788($l0, ($l1 + 15) & 0xFFFFFFFF);
break 4;
} while (false);
$l2 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = C4485::f4485($l0);
$l4 = $t28;
break 4;
} while (false);
$l4 = 0;
break 3;
} while (false);
$t29 = C3776::f3776($l0);
$l4 = 109;
break 2;
} while (false);
$t30 = C3776::f3776($l0);
$l4 = 107;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
