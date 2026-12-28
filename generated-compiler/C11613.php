<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11613 {
public static function f11613($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l5 = $l3 & 3;
$l6 = 0;
$l4 = 0;
do {
do {
$t1 = ($l3 < 4);
if ($t1) { break 1; }
$l7 = ($l2 + 28) & 0xFFFFFFFF;
$l8 = $l3 & 268435452;
$l4 = 0;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = $l7; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (($l7 + 4294967288) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (($l7 + 4294967280) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (($l7 + 4294967272) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + (((unpack('V', $__astroCompiler_M, $t3)[1]) + (((unpack('V', $__astroCompiler_M, $t4)[1]) + (((unpack('V', $__astroCompiler_M, $t5)[1]) + $l4) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = ($l7 + 32) & 0xFFFFFFFF;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$t6 = ($l8 !== $l6);
if ($t6) { continue 1; }
break;
}
$t7 = ($l5 === 0);
if ($t7) { break 2; }
} while (false);
$l7 = ((((($l6 << (3 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + $l4) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t9 = $l5;
if ($t9) { continue 1; }
break;
}
} while (false);
$l7 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
do {
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l4 <= (((unpack('V', $__astroCompiler_M, $t10)[1]) - $l5) & 0xFFFFFFFF));
if ($t12) { break 1; }
C11530::f11530($l1, $l5, $l4, 1, 1);
} while (false);
$l3 = ($l2 + $l7) & 0xFFFFFFFF;
$t13 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l8 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
do {
$t16 = (($l2 + 4) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l7 <= (($l8 - $l5) & 0xFFFFFFFF));
if ($t17) { break 1; }
C11530::f11530($l1, $l5, $l7, 1, 1);
$t18 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l1 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
break 2;
} while (false);
$t20 = ($l7 === 0);
if ($t20) { break 2; }
} while (false);
$t21 = ($l7 === 0);
if ($t21) { break 1; }
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t22)[1]) + $l5) & 0xFFFFFFFF, $l6, $l7);
} while (false);
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
$t23 = $l1 + 8; $t24 = $l5; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t25 = ($l2 !== $l3);
if ($t25) { continue 1; }
break;
}
} while (false);
$t26 = $l0; $t27 = 255; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l0 + 4; $t29 = $l4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
