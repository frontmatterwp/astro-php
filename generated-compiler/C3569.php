<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3569 {
public static function f3569($l0, $l1) {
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
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = C3601::f3601($l1, 102);
$l4 = $t1;
do {
do {
do {
do {
do {
do {
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (((((ord($__astroCompiler_M[$t2])) + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t3) { break 1; }
$t4 = C3629::f3629($l1);
$t5 = $t4;
if ($t5) { break 2; }
} while (false);
C3590::f3590(($l2 + 48) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 52; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 48; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l6 = ord($__astroCompiler_M[$t7]);
$t8 = $l4;
if ($t8) { break 2; }
C4397::f4397(($l2 + 40) & 0xFFFFFFFF, $l1, $l6, $l5);
$t9 = $l2 + 44; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 40; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l1 = ord($__astroCompiler_M[$t10]);
break 6;
} while (false);
$t11 = $l1 + 288; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
C4082::f4082(($l2 + 56) & 0xFFFFFFFF, $l1);
$t12 = C3601::f3601($l1, 126);
$l8 = $t12;
C3552::f3552($l1, 99);
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = C3601::f3601($l1, 102);
$l10 = $t14;
C3590::f3590(($l2 + 24) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 24; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l11 = ord($__astroCompiler_M[$t15]);
$t16 = $l2 + 28; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C4397::f4397(($l2 + 16) & 0xFFFFFFFF, $l1, $l11, unpack('V', $__astroCompiler_M, $t16)[1]);
$t17 = $l1 + 548; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l12 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l2 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l13 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l14 = ord($__astroCompiler_M[$t19]);
do {
do {
$t20 = $l1 + 544; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l15 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l15 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l6 + 16; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l5 < 48);
if ($t23) { break 1; }
$l5 = (($l5 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t24 = $l6; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ($l5 < (unpack('V', $__astroCompiler_M, $t24)[1]));
if ($t25) { break 1; }
$t26 = $l6 + 16; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 2;
} while (false);
$t28 = C7214::f7214($l15, 4, 48);
$l5 = $t28;
$t29 = ($l5 === 0);
if ($t29) { break 4; }
} while (false);
$t30 = $l5 + 4; $t31 = $l12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l5; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 56; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l5 + 8; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l2 + 64; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l5 + 16; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l2 + 72; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l5 + 24; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l5 + 44; $t44 = $l8; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
$t45 = $l5 + 40; $t46 = 4294967295; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l5 + 36; $t48 = $l13; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l5 + 32; $t50 = $l14; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
$t51 = $l10;
if ($t51) { break 2; }
break 4;
} while (false);
$t52 = $l1 + 544; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l1 + 548; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
C4398::f4398(($l2 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t52)[1], $l3, unpack('V', $__astroCompiler_M, $t53)[1], $l6, $l5);
$l1 = 65;
$t54 = $l2 + 36; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l5 = unpack('V', $__astroCompiler_M, $t54)[1];
break 4;
} while (false);
$t55 = $l1 + 548; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = C4399::f4399($l9, unpack('V', $__astroCompiler_M, $t55)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t56);
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t57 = (($l11 & 255) !== 35);
if ($t57) { break 1; }
$t58 = $l1 + 548; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = C4400::f4400($l9, unpack('V', $__astroCompiler_M, $t58)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t59);
} while (false);
do {
$t60 = $l4;
if ($t60) { break 1; }
$l1 = 24;
break 2;
} while (false);
$t61 = $l1 + 548; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l4 = unpack('V', $__astroCompiler_M, $t61)[1];
do {
$t62 = ($l8 === 0);
if ($t62) { break 1; }
$t63 = C4401::f4401($l3, $l4);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t63);
} while (false);
$t64 = $l1 + 544; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
C4398::f4398(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t64)[1], $l3, $l4, 24, $l5);
$l1 = 65;
$t65 = $l2 + 12; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l5 = unpack('V', $__astroCompiler_M, $t65)[1];
} while (false);
$t66 = $l0; $t67 = $l1; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255);
$t68 = $l0 + 4; $t69 = $l5; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
