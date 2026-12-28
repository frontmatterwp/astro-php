<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6955 {
public static function f6955($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l6 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C6937::f6937(($l2 + 24) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 24; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 1);
if ($t3) { break 2; }
$t4 = $l2 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = (((($l5 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t5) { break 2; }
$l5 = ($l5 + 4294967248) & 0xFFFFFFFF;
$t6 = ($l5 > 9);
if ($t6) { break 2; }
C11867::f11867($l2, $l6, 0, 10, 0);
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('P', $__astroCompiler_M, $t7)[1]) !== 0);
if ($t8) { break 3; }
$t9 = $l2; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l7 = unpack('P', $__astroCompiler_M, $t9)[1];
$l6 = __add64($l7, $l5);
$t10 = __ltu64($l6, $l7);
if ($t10) { break 3; }
C6938::f6938($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) !== $l3);
if ($t12) { break 1; }
$t13 = $l1 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) !== $l4);
if ($t14) { break 1; }
$t15 = $l0; $t16 = 0; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
break 3;
} while (false);
$t17 = $l0 + 8; $t18 = $l6; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l0; $t20 = 1; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
break 2;
} while (false);
$t21 = $l1 + 56; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l1 + 24; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = C6983::f6983(($l5 + $l4) & 0xFFFFFFFF, ($l5 + (unpack('V', $__astroCompiler_M, $t22)[1])) & 0xFFFFFFFF, 1161634, 7);
$l1 = $t23;
$t24 = $l0; $t25 = 2; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l0 + 8; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
