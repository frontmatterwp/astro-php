<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4024 {
public static function f4024($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 45);
if ($t4) { break 1; }
$t5 = $l1 + 64; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = C3776::f3776($l1);
$t8 = $l1 + 60; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 56; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t10 = ($l4 >= $l5);
if ($t10) { break 1; }
$t11 = $l1 + 52; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = ($l5 + $l3) & 0xFFFFFFFF;
$t12 = ($l2 === $l6);
if ($t12) { break 2; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t13 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l2 = ord($__astroCompiler_M[$t13]);
$t14 = $l2 + 1131008; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) === 0);
if ($t15) { continue 1; }
break;
}
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t16 = $l1 + 56; $t17 = $l6; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 5;
} while (false);
$l7 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t18 = ($l3 === 32);
if ($t18) { break 3; }
$l2 = ($l5 + $l3) & 0xFFFFFFFF;
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l6;
$t19 = $l2; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l2 = ord($__astroCompiler_M[$t19]);
$t20 = $l2 + 1131008; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) === 0);
if ($t21) { continue 1; }
break;
}
$l3 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t22 = $l1 + 56; $t23 = ($l5 + $l3) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = (__s32((__s8_32($l2 & 255))) > __s32(4294967295));
if ($t24) { break 3; }
C3790::f3790($l1);
break 3;
} while (false);
$l5 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3984::f3984(($l0 + 16) & 0xFFFFFFFF, $l1, 4);
$l8 = 1;
} while (false);
$t25 = $l0 + 8; $t26 = 0; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l0; $t28 = $l8; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
