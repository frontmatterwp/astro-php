<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3821 {
public static function f3821($l0) {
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
$l9 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = (ord($__astroCompiler_M[$t3])) + 1129984; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5) { break 1; }
$t6 = C4469::f4469($l0);
$l4 = $t6;
break 3;
} while (false);
$l5 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = $l1 + 12; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 60; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t10 = ($l6 >= $l5);
if ($t10) { break 1; }
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l5 + $l4) & 0xFFFFFFFF;
$t11 = ($l7 === $l3);
if ($t11) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t12 = $l7; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l7 = ord($__astroCompiler_M[$t12]);
$t13 = $l7 + 1130240; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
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
$l8 = ($l5 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = ($l4 === 32);
if ($t17) { break 3; }
$l7 = ($l5 + $l4) & 0xFFFFFFFF;
$l9 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l9;
$t18 = $l7; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l7 = ord($__astroCompiler_M[$t18]);
$t19 = $l7 + 1130240; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 0);
if ($t20) { continue 1; }
break;
}
$l4 = ($l9 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t21 = $l0 + 56; $t22 = ($l5 + $l4) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = (__s32((__s8_32($l7 & 255))) > __s32(4294967295));
if ($t23) { break 3; }
C3782::f3782($l1, $l0, $l2);
break 4;
} while (false);
$l5 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = ($l7 !== 92);
if ($t24) { break 1; }
$t25 = C3780::f3780(($l1 + 12) & 0xFFFFFFFF, $l0);
} while (false);
$l4 = 166;
break 2;
} while (false);
$t26 = C3778::f3778($l0);
$l4 = 1;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
