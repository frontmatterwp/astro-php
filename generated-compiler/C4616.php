<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4616 {
public static function f4616($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C4626::f4626(($l4 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 28; $t2 = $l5; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l6 = ord($__astroCompiler_M[$t3]);
$t4 = $l4 + 24; $t5 = $l6; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$l7 = 1;
$l8 = 0;
do {
$t6 = $l1 + 552; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 1);
if ($t7) { break 1; }
$t8 = C4223::f4223($l1);
$l8 = $t8;
} while (false);
C3975::f3975(($l4 + 32) & 0xFFFFFFFF, $l1);
do {
$t9 = C3601::f3601($l1, 141);
$l9 = $t9;
$t10 = $l9;
if ($t10) { break 1; }
$t11 = C4613::f4613(($l4 + 24) & 0xFFFFFFFF);
$l7 = $t11;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t12 = C4620::f4620(($l4 + 24) & 0xFFFFFFFF);
$t13 = $t12;
if ($t13) { break 1; }
C5931::f5931(($l4 + 8) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C4611::f4611(unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
$l10 = $t16;
$t17 = C4623::f4623(($l4 + 24) & 0xFFFFFFFF);
$l11 = $t17;
$t18 = $l1 + 221; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l12 = ord($__astroCompiler_M[$t18]);
$t19 = $l7;
if ($t19) { break 5; }
$t20 = $l11;
if ($t20) { break 2; }
break 5;
} while (false);
$t21 = C4623::f4623(($l4 + 24) & 0xFFFFFFFF);
$l10 = $t21;
$t22 = $l1 + 221; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l12 = ord($__astroCompiler_M[$t22]);
$t23 = $l7;
if ($t23) { break 3; }
$t24 = $l10;
if ($t24) { break 2; }
break 3;
} while (false);
$t25 = $l1 + 221; $t26 = 1; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
break 3;
} while (false);
$t27 = $l1 + 221; $t28 = 1; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
} while (false);
$l10 = 1;
$t29 = $l9;
if ($t29) { break 2; }
break 3;
} while (false);
$t30 = (($l9 | ($l10 ^ 1)) === 0);
if ($t30) { break 2; }
} while (false);
do {
$t31 = $l3;
if ($t31) { break 1; }
$t32 = $l7;
if ($t32) { break 3; }
} while (false);
C4004::f4004($l1, 130);
break 3;
} while (false);
C4005::f4005($l1, 130);
$t33 = $l1 + 292; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l1 + 548; $t35 = unpack('V', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
C3552::f3552($l1, 130);
} while (false);
$t36 = $l1 + 548; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l9 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l1 + 544; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l1 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 40; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l4 + 56; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l4 + 32; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l4 + 48; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = C3673::f3673($l1, $l2, $l9, $l6, $l5, $l8, ($l4 + 48) & 0xFFFFFFFF);
$l1 = $t44;
$t45 = $l0 + 6; $t46 = $l12; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
$t47 = $l0 + 5; $t48 = $l10; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255);
$t49 = $l0 + 4; $t50 = $l7; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
$t51 = $l0; $t52 = $l1; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
