<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4103 {
public static function f4103($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = C4062::f4062($l4);
$t2 = $t1;
if ($t2) { break 1; }
do {
do {
$l4 = $l4 & 255;
$t3 = ($l4 === 5);
if ($t3) { break 1; }
$t4 = ($l4 === 107);
if ($t4) { break 2; }
C4092::f4092(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t5 = $l3 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l4 = ord($__astroCompiler_M[$t6]);
break 6;
} while (false);
C4091::f4091(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l4 = ord($__astroCompiler_M[$t8]);
break 5;
} while (false);
$t9 = $l1 + 542; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10) { break 2; }
$t11 = $l1 + 552; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12) { break 3; }
C3640::f3640(($l3 + 64) & 0xFFFFFFFF, $l1);
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('P', $__astroCompiler_M, $t13)[1];
C4111::f4111(($l3 + 48) & 0xFFFFFFFF, $l1);
do {
$t14 = $l1 + 312; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) === 0);
if ($t15) { break 1; }
C3614::f3614($l1, ($l3 + 64) & 0xFFFFFFFF);
C3519::f3519(($l3 + 40) & 0xFFFFFFFF, $l1);
$t16 = $l3 + 44; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l3 + 40; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l4 = ord($__astroCompiler_M[$t17]);
break 5;
} while (false);
$t18 = $l1 + 548; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C4157::f4157(($l5 & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t18)[1]);
C3540::f3540(($l3 + 32) & 0xFFFFFFFF, $l1, $t19);
$t20 = $l3 + 36; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l3 + 32; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l4 = ord($__astroCompiler_M[$t21]);
C3642::f3642(($l3 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
C4101::f4101($l3, $l1);
$l4 = 28;
$t22 = $l3 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
break 3;
} while (false);
C4111::f4111(($l3 + 56) & 0xFFFFFFFF, $l1);
$t23 = $l3 + 60; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l3 + 56; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l4 = ord($__astroCompiler_M[$t24]);
break 2;
} while (false);
C4158::f4158(($l3 + 24) & 0xFFFFFFFF, $l1);
$l4 = 36;
$t25 = $l3 + 28; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
} while (false);
$t26 = $l0; $t27 = $l4; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l0 + 4; $t29 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
