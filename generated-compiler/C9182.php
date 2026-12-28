<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9182 {
public static function f9182($l0, $l1, $l2, $l3) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = ($__astroCompiler_G0 - 816) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C7511::f7511(($l4 + 32) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 32; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
C11460::f11460(($l4 + 608) & 0xFFFFFFFF, $l1);
$t2 = $l4 + 612; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
do {
$t3 = $l4 + 608; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l8 === 4294967295);
if ($t4) { break 1; }
$t5 = $l4 + 624; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 24; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l4 + 616; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 16; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l4 + 632; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 636; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0 + 12; $t14 = $l7; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = 4294967295; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t19 = $l7; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l8 = unpack('V', $__astroCompiler_M, $t19)[1];
$l8 = (($l8 > 1)) ? (($l8 + 4294967294) & 0xFFFFFFFF) : 9;
$t20 = ($l8 + 4294967274) & 0xFFFFFFFF;
if ($t20 === 0) { break 2; } elseif ($t20 === 1) { break 3; } else { break 1; }
} while (false);
$t21 = $l8;
if ($t21) { break 6; }
C244::f244(($l4 + 8) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF);
$t22 = $l4 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l4 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C9172::f9172(unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1], 1204648, 3);
$t25 = ($t24 === 0);
if ($t25) { break 6; }
C9183::f9183(($l4 + 608) & 0xFFFFFFFF, $l1, $l2, $l3);
$t26 = $l4 + 608; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = unpack('V', $__astroCompiler_M, $t26)[1];
__copy($__astroCompiler_M, ($l4 + 568) & 0xFFFFFFFF, ((($l4 + 608) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
do {
$t27 = ($l1 !== 4294967294);
if ($t27) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, 36);
$t28 = $l0; $t29 = 4294967294; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 9;
} while (false);
__copy($__astroCompiler_M, ($l4 + 144) & 0xFFFFFFFF, ((($l4 + 608) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 64);
__copy($__astroCompiler_M, ($l4 + 208) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, 36);
$t30 = C7522::f7522(104);
$l5 = $t30;
$t31 = $l5; $t32 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
__copy($__astroCompiler_M, ($l5 + 4) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l5 + 40) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF, 64);
$t33 = $l0 + 4; $t34 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = 16; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 8;
} while (false);
$l8 = ($l7 + 4) & 0xFFFFFFFF;
do {
$t37 = (($l2 & 2) === 0);
if ($t37) { break 1; }
C244::f244(($l4 + 24) & 0xFFFFFFFF, $l8);
$t38 = $l4 + 24; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l4 + 28; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = C9172::f9172(unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1], 1204651, 5);
$t41 = $t40;
if ($t41) { break 3; }
} while (false);
$t42 = (($l2 & 4) === 0);
if ($t42) { break 5; }
C244::f244(($l4 + 16) & 0xFFFFFFFF, $l8);
$t43 = $l4 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l4 + 20; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = C9172::f9172(unpack('V', $__astroCompiler_M, $t43)[1], unpack('V', $__astroCompiler_M, $t44)[1], 1204656, 12);
$t46 = ($t45 === 0);
if ($t46) { break 5; }
C9032::f9032(((($l4 + 348) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, $l1);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ((($l4 + 348) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
$t47 = $l0; $t48 = 4294967294; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 7;
} while (false);
C9167::f9167(($l4 + 608) & 0xFFFFFFFF, $l1, $l2, $l3);
$t49 = $l4 + 608; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l7 = unpack('V', $__astroCompiler_M, $t49)[1];
__copy($__astroCompiler_M, ($l4 + 568) & 0xFFFFFFFF, ((($l4 + 608) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
$t50 = ($l7 === 4294967294);
if ($t50) { break 2; }
__copy($__astroCompiler_M, ((($l4 + 40) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, ((($l4 + 608) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 64);
__copy($__astroCompiler_M, ((($l4 + 40) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, 36);
$t51 = $l4 + 40; $t52 = $l7; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C9048::f9048(($l4 + 608) & 0xFFFFFFFF, $l1);
$t53 = $l4 + 608; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = ((unpack('V', $__astroCompiler_M, $t53)[1]) === 4294967294);
if ($t54) { break 3; }
__copy($__astroCompiler_M, $l0, ($l4 + 40) & 0xFFFFFFFF, 104);
C7435::f7435(($l4 + 608) & 0xFFFFFFFF);
break 6;
} while (false);
C9032::f9032(((($l4 + 244) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, $l1);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ((($l4 + 244) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
$t55 = $l0; $t56 = 4294967294; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 5;
} while (false);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, 36);
$t57 = $l0; $t58 = 4294967294; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 4;
} while (false);
$t59 = $l4 + 612; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$l9 = ord($__astroCompiler_M[$t59]);
C7435::f7435(($l4 + 608) & 0xFFFFFFFF);
do {
$t60 = ($l9 === 0);
if ($t60) { break 1; }
$t61 = $l2 & 1;
if ($t61) { break 1; }
$t62 = $l0 + 36; $t63 = $l5; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 32; $t65 = $l6; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l0 + 16; $t67 = 2; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 12; $t69 = 1204668; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0 + 8; $t71 = 2; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0; $t73 = -2; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
C9184::f9184(($l4 + 40) & 0xFFFFFFFF);
break 4;
} while (false);
$t74 = $l4 + 460; $t75 = 0; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l4 + 452; $t77 = 17179869184; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
C9174::f9174(($l4 + 452) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF);
C9183::f9183(($l4 + 608) & 0xFFFFFFFF, $l1, $l2, $l3);
$t78 = $l4 + 608; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l5 = unpack('V', $__astroCompiler_M, $t78)[1];
$l10 = ((($l4 + 608) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
__copy($__astroCompiler_M, ($l4 + 568) & 0xFFFFFFFF, $l10, 36);
do {
$t79 = ($l5 !== 4294967294);
if ($t79) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, 36);
$t80 = $l0; $t81 = 4294967294; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
C9185::f9185(($l4 + 452) & 0xFFFFFFFF);
break 4;
} while (false);
$l11 = ((($l4 + 608) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
__copy($__astroCompiler_M, ((($l4 + 464) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, $l11, 64);
$t82 = $l4 + 464; $t83 = $l5; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
__copy($__astroCompiler_M, ((($l4 + 464) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, 36);
$l12 = ($l9) ? 1204668 : 1204670;
$l13 = ($l9) ? 2 : 3;
C9174::f9174(($l4 + 452) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF);
$l14 = ((($l4 + 712) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l15 = ((($l4 + 712) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t84 = $l1 + 5; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$l6 = ord($__astroCompiler_M[$t84]);
$t85 = $l1; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l5 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l5 + 28; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l7 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = $l5 + 24; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l8 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l5 + 20; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l16 = unpack('V', $__astroCompiler_M, $t88)[1];
C9176::f9176(($l4 + 608) & 0xFFFFFFFF, $l1, $l12, $l13);
do {
$t89 = $l4 + 608; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = ((unpack('V', $__astroCompiler_M, $t89)[1]) === 4294967295);
if ($t90) { break 1; }
$t91 = $l1 + 5; $t92 = $l6; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
$t93 = $l1; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l5 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l5 + 28; $t95 = $l7; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l5 + 24; $t97 = $l8; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l5 + 20; $t99 = $l16; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
} while (false);
$t100 = $l4 + 632; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l4 + 592; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l4 + 624; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l4 + 584; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l4 + 616; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l4 + 576; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l4 + 608; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$l17 = unpack('P', $__astroCompiler_M, $t109)[1];
$t110 = $l4 + 568; $t111 = $l17; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
C7422::f7422(($l4 + 568) & 0xFFFFFFFF);
do {
$t112 = ((($l17 & 0xFFFFFFFF)) !== 4294967295);
if ($t112) { break 1; }
C9183::f9183(($l4 + 608) & 0xFFFFFFFF, $l1, $l2, $l3);
$t113 = $l4 + 608; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l5 = unpack('V', $__astroCompiler_M, $t113)[1];
__copy($__astroCompiler_M, ($l4 + 568) & 0xFFFFFFFF, $l10, 36);
do {
$t114 = ($l5 !== 4294967294);
if ($t114) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, 36);
$t115 = $l0; $t116 = 4294967294; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
C9185::f9185(($l4 + 452) & 0xFFFFFFFF);
break 6;
} while (false);
__copy($__astroCompiler_M, $l14, $l11, 64);
$t117 = $l4 + 712; $t118 = $l5; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
__copy($__astroCompiler_M, $l15, ($l4 + 568) & 0xFFFFFFFF, 36);
C9174::f9174(($l4 + 452) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t119 = $l4 + 460; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l0 + 12; $t121 = unpack('V', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l4 + 452; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l0 + 4; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l0 + 16; $t126 = $l9; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255);
$t127 = $l0; $t128 = 17; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
break 3;
} while (false);
C7582::f7582(($l0 + 8) & 0xFFFFFFFF, $l7);
$t129 = $l0 + 4; $t130 = 4294967295; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
} while (false);
$t131 = $l0 + 36; $t132 = $l5; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l0 + 32; $t134 = $l6; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l0; $t136 = 4294967294; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 816) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
