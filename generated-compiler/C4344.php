<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4344 {
public static function f4344($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C3604::f3604($l1);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l12 = unpack('P', $__astroCompiler_M, $t1)[1];
do {
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l4 = ((unpack('P', $__astroCompiler_M, $t2)[1]) & 0xFFFFFFFF);
$t3 = (($l4 & 255) === 5);
if ($t3) { break 1; }
$l5 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$l6 = ($l12 & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t4 = $l1 + 553; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (ord($__astroCompiler_M[$t4])) & 4;
if ($t5) { break 1; }
$t6 = C4095::f4095(($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
C3953::f3953($l1, $t6);
} while (false);
C3604::f3604($l1);
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l12 = unpack('P', $__astroCompiler_M, $t7)[1];
$l5 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$l6 = ($l12 & 0xFFFFFFFF);
} while (false);
C3552::f3552($l1, 110);
$t8 = $l1 + 288; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l12 = unpack('P', $__astroCompiler_M, $t8)[1];
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l13 = unpack('P', $__astroCompiler_M, $t9)[1];
$l7 = ($l13 & 0xFFFFFFFF);
$l8 = $l7 & 255;
$t10 = ($l8 === 10);
if ($t10) { break 1; }
do {
do {
do {
$t11 = ($l8 === 35);
if ($t11) { break 1; }
$t12 = ($l8 === 82);
if ($t12) { break 2; }
$t13 = ($l8 !== 134);
if ($t13) { break 3; }
C4334::f4334(($l2 + 80) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, 255, 0, (int)((($l4 & 255) === 5)));
$l1 = 9;
$t14 = $l2 + 84; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
break 11;
} while (false);
C3604::f3604($l1);
C4345::f4345(($l2 + 96) & 0xFFFFFFFF, $l1, $l3, ($l12 & 0xFFFFFFFF), $l6, $l5, 0, (int)((($l4 & 255) === 5)));
$t15 = $l2 + 100; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l8 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l2 + 96; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l1 = ord($__astroCompiler_M[$t16]);
break 10;
} while (false);
C3612::f3612(($l2 + 112) & 0xFFFFFFFF, $l1);
C3604::f3604($l1);
$t17 = $l1 + 296; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = C4192::f4192(ord($__astroCompiler_M[$t17]));
$t19 = $t18;
if ($t19) { break 3; }
C3614::f3614($l1, ($l2 + 112) & 0xFFFFFFFF);
$t20 = $l1 + 288; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l12 = unpack('P', $__astroCompiler_M, $t20)[1];
$t21 = $l1 + 296; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$l13 = unpack('P', $__astroCompiler_M, $t21)[1];
$l7 = ($l13 & 0xFFFFFFFF);
} while (false);
do {
$t22 = (($l7 & 255) !== 5);
if ($t22) { break 1; }
$t23 = C3621::f3621($l1);
$t24 = $t23;
if ($t24) { break 4; }
$t25 = $l1 + 288; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$l12 = unpack('P', $__astroCompiler_M, $t25)[1];
$t26 = $l1 + 296; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l13 = unpack('P', $__astroCompiler_M, $t26)[1];
$l7 = ($l13 & 0xFFFFFFFF);
} while (false);
do {
$t27 = (($l7 & 255) !== 75);
if ($t27) { break 1; }
$t28 = C3622::f3622($l1);
$t29 = $t28;
if ($t29) { break 5; }
$t30 = $l1 + 288; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$l12 = unpack('P', $__astroCompiler_M, $t30)[1];
$t31 = $l1 + 296; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$l13 = unpack('P', $__astroCompiler_M, $t31)[1];
$l7 = ($l13 & 0xFFFFFFFF);
} while (false);
$l8 = $l7 & 255;
$t32 = ($l8 === 133);
if ($t32) { break 5; }
$l9 = 0;
do {
$t33 = ($l8 !== 39);
if ($t33) { break 1; }
$l9 = ((int)((($l4 & 255) !== 5))) & ((int)((($l13 & 65536) === 0)));
} while (false);
$t34 = $l1 + 553; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l10 = ord($__astroCompiler_M[$t34]);
$t35 = $l1 + 553; $t36 = $l10 & 254; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
C4047::f4047(($l2 + 72) & 0xFFFFFFFF, $l1);
$t37 = $l2 + 76; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l11 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l2 + 72; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$l8 = ord($__astroCompiler_M[$t38]);
$t39 = $l1 + 553; $t40 = $l10; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
do {
do {
$t41 = $l1 + 296; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$l10 = ord($__astroCompiler_M[$t41]);
$t42 = ($l10 === 25);
if ($t42) { break 1; }
$t43 = ($l10 === 43);
if ($t43) { break 2; }
C4334::f4334(($l2 + 32) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, $l8, $l11, (int)((($l4 & 255) === 5)));
$l1 = 9;
$t44 = $l2 + 36; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l8 = unpack('V', $__astroCompiler_M, $t44)[1];
break 10;
} while (false);
C4168::f4168(($l2 + 48) & 0xFFFFFFFF, $l8, $l11, $l1);
$t45 = $l2 + 48; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = $l2 + 52; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
C4337::f4337(($l2 + 40) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)), ord($__astroCompiler_M[$t45]), unpack('V', $__astroCompiler_M, $t46)[1]);
$l1 = 7;
$t47 = $l2 + 44; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l8 = unpack('V', $__astroCompiler_M, $t47)[1];
break 9;
} while (false);
$l10 = ($l12 & 0xFFFFFFFF);
$t48 = $l9 & ((int)((($l8 & 255) === 7)));
if ($t48) { break 6; }
break 7;
} while (false);
C3604::f3604($l1);
C4345::f4345(($l2 + 88) & 0xFFFFFFFF, $l1, $l3, ($l12 & 0xFFFFFFFF), $l6, $l5, 2, (int)((($l4 & 255) === 5)));
$t49 = $l2 + 92; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l8 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l2 + 88; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$l1 = ord($__astroCompiler_M[$t50]);
break 7;
} while (false);
C4345::f4345(($l2 + 104) & 0xFFFFFFFF, $l1, $l3, ($l12 & 0xFFFFFFFF), $l6, $l5, 1, (int)((($l4 & 255) === 5)));
$t51 = $l2 + 108; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l8 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l2 + 104; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$l1 = ord($__astroCompiler_M[$t52]);
C3642::f3642(($l2 + 112) & 0xFFFFFFFF);
break 6;
} while (false);
C4346::f4346(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)));
$t53 = $l2 + 12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l8 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l2 + 8; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$l1 = ord($__astroCompiler_M[$t54]);
break 5;
} while (false);
C4346::f4346(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)));
$t55 = $l2 + 20; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l8 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l2 + 16; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$l1 = ord($__astroCompiler_M[$t56]);
break 4;
} while (false);
C4334::f4334(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, 255, 0, (int)((($l4 & 255) === 5)));
$l1 = 9;
$t57 = $l2 + 28; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l8 = unpack('V', $__astroCompiler_M, $t57)[1];
break 3;
} while (false);
$t58 = $l1 + 548; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = C4347::f4347($l10, unpack('V', $__astroCompiler_M, $t58)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t59);
} while (false);
do {
$t60 = (($l7 & 255) !== 82);
if ($t60) { break 1; }
$t61 = $l1 + 548; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = C4348::f4348($l10, unpack('V', $__astroCompiler_M, $t61)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t62);
} while (false);
C4168::f4168(($l2 + 64) & 0xFFFFFFFF, $l8, $l11, $l1);
$t63 = $l2 + 64; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = $l2 + 68; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
C4338::f4338(($l2 + 56) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)), ord($__astroCompiler_M[$t63]), unpack('V', $__astroCompiler_M, $t64)[1]);
$l1 = 8;
$t65 = $l2 + 60; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l8 = unpack('V', $__astroCompiler_M, $t65)[1];
} while (false);
$t66 = $l0; $t67 = $l1; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255);
$t68 = $l0 + 4; $t69 = $l8; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
