<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4243 {
public static function f4243($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = C3601::f3601($l1, 143);
$l7 = $t0;
C4248::f4248(($l6 + 52) & 0xFFFFFFFF, $l1, $l4);
$t1 = $l6 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l8 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l6 + 48; $t3 = $l8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 52; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l9 = ord($__astroCompiler_M[$t4]);
$t5 = $l6 + 44; $t6 = $l9; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$t7 = $l6 + 60; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l10 = ord($__astroCompiler_M[$t7]);
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l11 = ((unpack('P', $__astroCompiler_M, $t8)[1]) & 0xFFFFFFFF);
$t9 = (($l11 & 255) === 126);
if ($t9) { break 1; }
$l12 = 0;
break 2;
} while (false);
$t10 = $l1 + 288; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l13 = unpack('P', $__astroCompiler_M, $t10)[1];
C3604::f3604($l1);
$l12 = 1;
} while (false);
do {
do {
do {
$t11 = $l7;
if ($t11) { break 1; }
$t12 = $l1 + 296; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) + 4294967189) & 0xFFFFFFFF;
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 2; } elseif ($t13 === 2) { break 2; } elseif ($t13 === 3) { break 1; } else { break 2; }
} while (false);
do {
$t14 = $l4 + 16; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = (((ord($__astroCompiler_M[$t14])) & 33) === 0);
if ($t15) { break 1; }
C3890::f3890($l1, $l4, 61406, $l6);
} while (false);
$l12 = 1;
C4252::f4252($l6, $l1, $l2, $l3, $l7, $l9, $l8, $l10 & 1, (int)((($l11 & 255) === 126)), $l4, $l5);
$t16 = $l6 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
break 2;
} while (false);
do {
$t17 = C3601::f3601($l1, 96);
$l7 = $t17;
$t18 = ($l7 === 0);
if ($t18) { break 1; }
$t19 = ($l12 === 0);
if ($t19) { break 1; }
C7107::f7107(($l6 + 32) & 0xFFFFFFFF, ($l13 & 0xFFFFFFFF), ((__shru64($l13, 32)) & 0xFFFFFFFF), 1);
$t20 = $l6 + 32; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l6 + 36; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = C4268::f4268(unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t22);
} while (false);
do {
$t23 = C4239::f4239($l4, 1);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = $l6 + 56; $t26 = $l13; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l6 + 52; $t28 = $l12; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
C4257::f4257(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, $l9, $l8, $l10 & 1, ($l6 + 52) & 0xFFFFFFFF, $l7, $l4, $l5);
$t29 = $l6 + 28; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l6 + 24; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l12 = ord($__astroCompiler_M[$t30]);
break 2;
} while (false);
do {
$t31 = ($l12 === 0);
if ($t31) { break 1; }
$t32 = C4269::f4269(($l13 & 0xFFFFFFFF), ((__shru64($l13, 32)) & 0xFFFFFFFF));
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t32);
} while (false);
$t33 = C6147::f6147(($l6 + 44) & 0xFFFFFFFF, 1114390, 11);
$l3 = $t33;
do {
$l12 = $l10 & 1;
$t34 = $l12;
if ($t34) { break 1; }
$t35 = ($l3 === 0);
if ($t35) { break 1; }
C6306::f6306(($l6 + 16) & 0xFFFFFFFF, ($l6 + 44) & 0xFFFFFFFF);
$t36 = $l6 + 16; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l6 + 20; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = C4270::f4270(unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t38);
} while (false);
C4260::f4260(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l9, $l8, $l12, $l7, $l4, $l5);
$l12 = 3;
$t39 = $l6 + 12; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l1 = unpack('V', $__astroCompiler_M, $t39)[1];
} while (false);
$t40 = $l0 + 4; $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0; $t43 = $l12; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$__astroCompiler_G0 = ($l6 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
