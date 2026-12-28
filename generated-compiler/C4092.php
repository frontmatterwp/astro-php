<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4092 {
public static function f4092($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l4 = ((unpack('P', $__astroCompiler_M, $t0)[1]) & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t1 = ($l5 === 113);
if ($t1) { break 1; }
$t2 = ($l5 === 124);
if ($t2) { break 1; }
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('P', $__astroCompiler_M, $t3)[1];
do {
$t4 = (($l4 & 255) !== 107);
if ($t4) { break 1; }
$t5 = $l1 + 542; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) << (16 & 31)) & 0xFFFFFFFF;
if ($t6) { break 3; }
} while (false);
C4052::f4052(($l3 + 24) & 0xFFFFFFFF, $l1);
$t7 = $l3 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 24; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l4 = ord($__astroCompiler_M[$t8]);
do {
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('P', $__astroCompiler_M, $t9)[1];
$l6 = ($l8 & 0xFFFFFFFF);
$l5 = $l6 & 255;
$t10 = ($l5 === 113);
if ($t10) { break 1; }
$t11 = ($l5 !== 124);
if ($t11) { break 4; }
} while (false);
$t12 = (($l8 & 256) !== 0);
if ($t12) { break 3; }
$t13 = C4108::f4108($l6);
$l5 = $t13;
C3604::f3604($l1);
C4109::f4109(($l3 + 16) & 0xFFFFFFFF, $l4, $l2, $l1);
$l4 = 29;
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 16; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = C4110::f4110(unpack('V', $__astroCompiler_M, $t14)[1], ($l7 & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t15)[1], $l5, 0, ord($__astroCompiler_M[$t16]), unpack('V', $__astroCompiler_M, $t17)[1]);
$l2 = $t18;
break 3;
} while (false);
$t19 = C4108::f4108($l4);
$l5 = $t19;
C3604::f3604($l1);
C4093::f4093(($l3 + 40) & 0xFFFFFFFF, $l1, $l2);
$t20 = $l3 + 40; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = $l3 + 44; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C4109::f4109(($l3 + 32) & 0xFFFFFFFF, ord($__astroCompiler_M[$t20]), unpack('V', $__astroCompiler_M, $t21)[1], $l1);
$l4 = 29;
$t22 = $l1 + 544; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l1 + 548; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l3 + 32; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = $l3 + 36; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = C4110::f4110(unpack('V', $__astroCompiler_M, $t22)[1], $l2, unpack('V', $__astroCompiler_M, $t23)[1], $l5, 1, ord($__astroCompiler_M[$t24]), unpack('V', $__astroCompiler_M, $t25)[1]);
$l2 = $t26;
break 2;
} while (false);
C4111::f4111(($l3 + 8) & 0xFFFFFFFF, $l1);
$t27 = $l3 + 12; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l2 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l3 + 8; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l4 = ord($__astroCompiler_M[$t28]);
} while (false);
$t29 = $l0; $t30 = $l4; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l0 + 4; $t32 = $l2; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
