<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3753 {
public static function f3753($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = ($l3 === $l4);
if ($t3) { break 2; }
$l5 = ($l3 + 96) & 0xFFFFFFFF;
$t4 = $l1; $t5 = $l5; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C7068::f7068(($l2 + 20) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$l3 = $l5;
$t6 = $l2 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 0);
if ($t7) { continue 1; }
break;
}
$t8 = $l2 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l2 + 16; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 20; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('P', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 8; $t13 = $l6; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = ((($l6 & 0xFFFFFFFF)) === 1);
if ($t14) { break 3; }
break 4;
} while (false);
$t15 = $l1; $t16 = 0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
$t17 = $l1 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l3 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = ($l3 === 0);
if ($t18) { break 2; }
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t20 = ($l3 === $l4);
if ($t20) { break 3; }
$l5 = ($l3 + 96) & 0xFFFFFFFF;
$t21 = $l1 + 8; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C7068::f7068(($l2 + 8) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$l3 = $l5;
$t23 = $l2 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) !== 1);
if ($t24) { continue 1; }
break;
}
} while (false);
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 16; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C7098::f7098($l0, unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1]);
break 2;
} while (false);
$t27 = $l0; $t28 = 4294967294; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
