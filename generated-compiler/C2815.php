<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2815 {
public static function f2815($l0, $l1, $l2, $l3) {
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
$l13 = 0;
$l4 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C6182::f6182(($l2 + 8) & 0xFFFFFFFF);
$t3 = $l3 + 352; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C2616::f2616(($l4 + 112) & 0xFFFFFFFF, $t2, unpack('V', $__astroCompiler_M, $t3)[1]);
$t4 = $l4 + 116; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 124; $t6 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 112; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l8 = ord($__astroCompiler_M[$t7]);
$t8 = $l4 + 120; $t9 = $l8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
C2643::f2643(($l4 + 128) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
do {
$t10 = $l4 + 139; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l1 = ord($__astroCompiler_M[$t10]);
$t11 = ($l1 === 2);
if ($t11) { break 1; }
$t12 = $l4 + 138; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l9 = ord($__astroCompiler_M[$t12]);
$t13 = $l4 + 137; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l10 = ord($__astroCompiler_M[$t13]);
$t14 = $l4 + 136; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l11 = ord($__astroCompiler_M[$t14]);
$t15 = $l4 + 132; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l12 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l4 + 128; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C1075::f1075(($l4 + 104) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t16)[1], $l3);
$t17 = $l4 + 108; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l2 = unpack('V', $__astroCompiler_M, $t17)[1];
do {
$t18 = $l11;
if ($t18) { break 1; }
do {
$t19 = $l10 & 1;
if ($t19) { break 1; }
C2819::f2819(($l4 + 128) & 0xFFFFFFFF, $l8, $l7, 0, $l3);
$t20 = $l4 + 140; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l7 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 136; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l8 = ord($__astroCompiler_M[$t21]);
$t22 = $l4 + 128; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = $l4 + 132; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C2803::f2803(($l4 + 96) & 0xFFFFFFFF, $l2, ord($__astroCompiler_M[$t22]), unpack('V', $__astroCompiler_M, $t23)[1], $l6, $l5, $l3);
$l1 = 15;
$t24 = $l4 + 100; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l2 = unpack('V', $__astroCompiler_M, $t24)[1];
break 4;
} while (false);
$t25 = C2820::f2820($l12);
C1075::f1075(($l4 + 88) & 0xFFFFFFFF, $t25, $l3);
$t26 = $l4 + 92; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = unpack('V', $__astroCompiler_M, $t26)[1];
C2819::f2819(($l4 + 128) & 0xFFFFFFFF, $l8, $l7, 0, $l3);
$t27 = $l4 + 140; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l7 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 136; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l8 = ord($__astroCompiler_M[$t28]);
$t29 = $l4 + 132; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l12 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l4 + 128; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l10 = ord($__astroCompiler_M[$t30]);
do {
do {
$t31 = $l9 & 1;
if ($t31) { break 1; }
C2810::f2810(($l4 + 80) & 0xFFFFFFFF, 7, $l1, $l10, $l12, 7, $l2, $l6, $l5, $l3);
$t32 = $l4 + 84; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l2 = unpack('V', $__astroCompiler_M, $t32)[1];
break 2;
} while (false);
$t33 = C2801::f2801($l1, $l10, $l12, $l3);
C2802::f2802(($l4 + 72) & 0xFFFFFFFF, $l2, 15, $t33, $l6, $l5, $l3);
$t34 = $l4 + 76; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l2 = unpack('V', $__astroCompiler_M, $t34)[1];
} while (false);
$l1 = 15;
break 3;
} while (false);
$t35 = $l12 + 12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C2808::f2808(($l4 + 64) & 0xFFFFFFFF, $l1 & 1, (unpack('V', $__astroCompiler_M, $t36)[1]) ? (unpack('V', $__astroCompiler_M, $t35)[1]) : 0, ($l4 + 120) & 0xFFFFFFFF, $l3);
do {
do {
$t37 = $l4 + 64; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ((unpack('V', $__astroCompiler_M, $t37)[1]) === 0);
if ($t38) { break 1; }
$l1 = 7;
$t39 = $l10 & 1;
if ($t39) { break 4; }
$t40 = $l9 & 1;
if ($t40) { break 2; }
C2813::f2813(($l4 + 56) & 0xFFFFFFFF, 7, $l2, $l6, $l5, $l3);
$t41 = $l4 + 60; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l2 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l4 + 56; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$l1 = ord($__astroCompiler_M[$t42]);
break 4;
} while (false);
$t43 = C2821::f2821($l12, $l3);
C1075::f1075(($l4 + 40) & 0xFFFFFFFF, $t43, $l3);
$t44 = $l4 + 44; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l12 = unpack('V', $__astroCompiler_M, $t44)[1];
C2819::f2819(($l4 + 128) & 0xFFFFFFFF, $l8, $l7, 0, $l3);
$t45 = $l4 + 140; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l7 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l4 + 136; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$l8 = ord($__astroCompiler_M[$t46]);
$t47 = $l4 + 132; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l11 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l4 + 128; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$l13 = ord($__astroCompiler_M[$t48]);
do {
$t49 = $l10 & 1;
if ($t49) { break 1; }
C2822::f2822(($l4 + 32) & 0xFFFFFFFF, $l12, $l13, $l11, $l2, $l6, $l5, $l3);
$t50 = $l4 + 36; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l2 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l4 + 32; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l1 = ord($__astroCompiler_M[$t51]);
break 4;
} while (false);
do {
$t52 = $l9 & 1;
if ($t52) { break 1; }
C2810::f2810(($l4 + 24) & 0xFFFFFFFF, 7, $l12, $l13, $l11, 7, $l2, $l6, $l5, $l3);
$l1 = 15;
$t53 = $l4 + 28; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l2 = unpack('V', $__astroCompiler_M, $t53)[1];
break 4;
} while (false);
$l1 = 15;
$t54 = C2801::f2801($l12, $l13, $l11, $l3);
C2802::f2802(($l4 + 16) & 0xFFFFFFFF, $l2, 15, $t54, $l6, $l5, $l3);
$t55 = $l4 + 20; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l2 = unpack('V', $__astroCompiler_M, $t55)[1];
break 3;
} while (false);
C2819::f2819(($l4 + 128) & 0xFFFFFFFF, $l8, $l7, 0, $l3);
$t56 = $l4 + 140; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l7 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l4 + 136; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$l8 = ord($__astroCompiler_M[$t57]);
$t58 = $l4 + 128; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$t59 = $l4 + 132; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
C2802::f2802(($l4 + 48) & 0xFFFFFFFF, $l2, ord($__astroCompiler_M[$t58]), unpack('V', $__astroCompiler_M, $t59)[1], $l6, $l5, $l3);
$l1 = 15;
$t60 = $l4 + 52; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l2 = unpack('V', $__astroCompiler_M, $t60)[1];
break 2;
} while (false);
C2819::f2819(($l4 + 128) & 0xFFFFFFFF, $l8, $l7, 0, $l3);
$t61 = $l4 + 140; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l7 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l4 + 136; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$l8 = ord($__astroCompiler_M[$t62]);
$t63 = $l2 + 24; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l2 + 28; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = $l4 + 128; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$t66 = $l4 + 132; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
C2804::f2804(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t63)[1], unpack('V', $__astroCompiler_M, $t64)[1], ord($__astroCompiler_M[$t65]), unpack('V', $__astroCompiler_M, $t66)[1], $l6, $l5, $l3);
$l1 = 25;
$t67 = $l4 + 12; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l2 = unpack('V', $__astroCompiler_M, $t67)[1];
} while (false);
$t68 = $l0 + 12; $t69 = $l7; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0 + 8; $t71 = $l8; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255);
$t72 = $l0 + 4; $t73 = $l2; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l0; $t75 = $l1; if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255);
$__astroCompiler_G0 = ($l4 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
