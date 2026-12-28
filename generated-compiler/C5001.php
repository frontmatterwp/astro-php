<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5001 {
public static function f5001($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l2 = ((int)((($l2 & 255) > 19))) | (($l3 & 2) >> (1 & 31));
do {
do {
$t0 = $l1 + 206; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$l3 = 0;
$t2 = $l4 + 18; $t3 = 0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
break 2;
} while (false);
do {
do {
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l3;
if ($t5) { break 1; }
$t6 = $l4 + 18; $t7 = 0; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
break 2;
} while (false);
$t8 = C4826::f4826($l1, ($l3 + 4294967295) & 0xFFFFFFFF);
$l5 = $t8;
$t9 = $l4 + 18; $t10 = $l5; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l1 + 206; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l3 = ord($__astroCompiler_M[$t11]);
$t12 = $l5;
if ($t12) { break 2; }
$t13 = (($l3 & 1) === 0);
if ($t13) { break 2; }
} while (false);
C6306::f6306(($l4 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$l3 = 1;
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C4826::f4826($l1, unpack('V', $__astroCompiler_M, $t14)[1]);
$t16 = $t15;
if ($t16) { break 1; }
do {
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) !== 255);
if ($t18) { break 1; }
$l3 = 0;
break 2;
} while (false);
C6306::f6306($l4, ($l0 + 16) & 0xFFFFFFFF);
$t19 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = C4826::f4826($l1, unpack('V', $__astroCompiler_M, $t19)[1]);
$l3 = $t20;
} while (false);
$t21 = $l4 + 19; $t22 = $l3; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l4 + 20; $t24 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 28; $t26 = ($l4 + 18) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 24; $t28 = ($l4 + 19) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
do {
do {
$t29 = $l2;
if ($t29) { break 1; }
C4782::f4782(($l4 + 20) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$l0 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l0, 40);
C4782::f4782(($l4 + 20) & 0xFFFFFFFF, $l1);
C4747::f4747($l0, 41);
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
