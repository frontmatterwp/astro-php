<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9186 {
public static function f9186($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 736) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C7511::f7511(($l4 + 32) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 32; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
C11460::f11460(($l4 + 480) & 0xFFFFFFFF, $l1);
$t2 = $l4 + 484; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
do {
$t3 = $l4 + 480; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l8 === 4294967295);
if ($t4) { break 1; }
$t5 = $l4 + 496; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 24; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l4 + 488; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 16; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l4 + 504; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 508; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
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
$t19 = $l7; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l8 = unpack('V', $__astroCompiler_M, $t19)[1];
$l8 = (($l8 > 1)) ? (($l8 + 4294967294) & 0xFFFFFFFF) : 9;
$t20 = ($l8 + 4294967274) & 0xFFFFFFFF;
if ($t20 === 0) { break 2; } elseif ($t20 === 1) { break 3; } else { break 1; }
} while (false);
$t21 = $l8;
if ($t21) { break 5; }
C244::f244(($l4 + 8) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF);
$t22 = $l4 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l4 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C9172::f9172(unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1], 1204648, 3);
$t25 = ($t24 === 0);
if ($t25) { break 5; }
C9187::f9187(($l4 + 480) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
$t26 = $l4 + 480; if ($t26 < 0 || $t26 + 2 > $__astroCompiler_N) __oob($t26);
$l5 = (ord($__astroCompiler_M[$t26]) | (ord($__astroCompiler_M[$t26 + 1]) << 8));
$t27 = ($l5 !== 65535);
if ($t27) { break 1; }
$l1 = ($l4 + 442) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l1, ((($l4 + 480) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l1, 36);
$t28 = $l0; $t29 = 65535; if ($t28 < 0 || $t28 + 2 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255);
break 8;
} while (false);
__copy($__astroCompiler_M, ($l4 + 440) & 0xFFFFFFFF, (($l4 + 480) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ($l4 + 172) & 0xFFFFFFFF, ((($l4 + 480) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 88);
__copy($__astroCompiler_M, ($l4 + 262) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF, 38);
$t30 = C7522::f7522(128);
$l1 = $t30;
$t31 = $l1; $t32 = $l5; if ($t31 < 0 || $t31 + 2 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255);
__copy($__astroCompiler_M, ($l1 + 2) & 0xFFFFFFFF, ($l4 + 262) & 0xFFFFFFFF, 38);
__copy($__astroCompiler_M, ($l1 + 40) & 0xFFFFFFFF, ($l4 + 172) & 0xFFFFFFFF, 88);
$t33 = $l0 + 4; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = 356; if ($t35 < 0 || $t35 + 2 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255);
break 7;
} while (false);
$l8 = ($l7 + 4) & 0xFFFFFFFF;
do {
do {
$t37 = (($l2 & 2) === 0);
if ($t37) { break 1; }
C244::f244(($l4 + 24) & 0xFFFFFFFF, $l8);
$t38 = $l4 + 24; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l4 + 28; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = C9172::f9172(unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1], 1204651, 5);
$t41 = $t40;
if ($t41) { break 2; }
} while (false);
$t42 = (($l2 & 4) === 0);
if ($t42) { break 5; }
C244::f244(($l4 + 16) & 0xFFFFFFFF, $l8);
$t43 = $l4 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l4 + 20; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = C9172::f9172(unpack('V', $__astroCompiler_M, $t43)[1], unpack('V', $__astroCompiler_M, $t44)[1], 1204656, 12);
$t46 = ($t45 === 0);
if ($t46) { break 5; }
C9188::f9188(($l4 + 480) & 0xFFFFFFFF, $l1, $l3);
do {
$t47 = $l4 + 480; if ($t47 < 0 || $t47 + 2 > $__astroCompiler_N) __oob($t47);
$l7 = (ord($__astroCompiler_M[$t47]) | (ord($__astroCompiler_M[$t47 + 1]) << 8));
$t48 = ($l7 !== 65535);
if ($t48) { break 1; }
$l1 = ($l4 + 442) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l1, ((($l4 + 480) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l1, 36);
$t49 = $l0; $t50 = 65535; if ($t49 < 0 || $t49 + 2 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255);
break 8;
} while (false);
__copy($__astroCompiler_M, ($l4 + 440) & 0xFFFFFFFF, (($l4 + 480) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ((($l4 + 44) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, ((($l4 + 480) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 88);
__copy($__astroCompiler_M, (($l4 + 44) & 0xFFFFFFFF) | 2, ($l4 + 440) & 0xFFFFFFFF, 38);
$t51 = $l4 + 44; $t52 = $l7; if ($t51 < 0 || $t51 + 2 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255);
break 4;
} while (false);
C9189::f9189(($l4 + 480) & 0xFFFFFFFF, $l1, $l3);
$t53 = $l4 + 480; if ($t53 < 0 || $t53 + 2 > $__astroCompiler_N) __oob($t53);
$l7 = (ord($__astroCompiler_M[$t53]) | (ord($__astroCompiler_M[$t53 + 1]) << 8));
$t54 = ($l7 === 65535);
if ($t54) { break 2; }
__copy($__astroCompiler_M, ($l4 + 440) & 0xFFFFFFFF, (($l4 + 480) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ((($l4 + 44) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, ((($l4 + 480) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 88);
__copy($__astroCompiler_M, (($l4 + 44) & 0xFFFFFFFF) | 2, ($l4 + 440) & 0xFFFFFFFF, 38);
$t55 = $l4 + 44; $t56 = $l7; if ($t55 < 0 || $t55 + 2 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255);
break 3;
} while (false);
C9169::f9169(($l4 + 480) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
$t57 = $l4 + 480; if ($t57 < 0 || $t57 + 2 > $__astroCompiler_N) __oob($t57);
$l7 = (ord($__astroCompiler_M[$t57]) | (ord($__astroCompiler_M[$t57 + 1]) << 8));
$t58 = ($l7 === 65535);
if ($t58) { break 1; }
__copy($__astroCompiler_M, ($l4 + 440) & 0xFFFFFFFF, (($l4 + 480) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ((($l4 + 44) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, ((($l4 + 480) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 88);
__copy($__astroCompiler_M, (($l4 + 44) & 0xFFFFFFFF) | 2, ($l4 + 440) & 0xFFFFFFFF, 38);
$t59 = $l4 + 44; $t60 = $l7; if ($t59 < 0 || $t59 + 2 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255);
break 3;
} while (false);
$l1 = ($l4 + 442) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l1, ((($l4 + 480) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l1, 36);
$t61 = $l0; $t62 = 65535; if ($t61 < 0 || $t61 + 2 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255);
break 5;
} while (false);
$l1 = ($l4 + 442) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l1, ((($l4 + 480) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l1, 36);
$t63 = $l0; $t64 = 65535; if ($t63 < 0 || $t63 + 2 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255);
break 4;
} while (false);
C9048::f9048(($l4 + 480) & 0xFFFFFFFF, $l1);
do {
$t65 = $l4 + 480; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = ((unpack('V', $__astroCompiler_M, $t65)[1]) === 4294967294);
if ($t66) { break 1; }
__copy($__astroCompiler_M, $l0, ($l4 + 44) & 0xFFFFFFFF, 128);
C7435::f7435(($l4 + 480) & 0xFFFFFFFF);
break 4;
} while (false);
$t67 = $l4 + 484; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$l9 = ord($__astroCompiler_M[$t67]);
C7435::f7435(($l4 + 480) & 0xFFFFFFFF);
do {
$t68 = ($l9 === 0);
if ($t68) { break 1; }
$t69 = $l2 & 1;
if ($t69) { break 1; }
$t70 = $l0 + 36; $t71 = $l5; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0 + 32; $t73 = $l6; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l0 + 16; $t75 = 2; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0 + 12; $t77 = 1204668; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0 + 4; $t79 = 12884901887; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l0; $t81 = 65535; if ($t80 < 0 || $t80 + 2 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255);
C9190::f9190(($l4 + 44) & 0xFFFFFFFF);
break 4;
} while (false);
$t82 = $l4 + 308; $t83 = 0; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4 + 300; $t85 = 17179869184; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
C9180::f9180(($l4 + 300) & 0xFFFFFFFF, ($l4 + 44) & 0xFFFFFFFF);
C9187::f9187(($l4 + 480) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
$t86 = $l4 + 480; if ($t86 < 0 || $t86 + 2 > $__astroCompiler_N) __oob($t86);
$l5 = (ord($__astroCompiler_M[$t86]) | (ord($__astroCompiler_M[$t86 + 1]) << 8));
$t87 = ($l5 !== 65535);
if ($t87) { break 1; }
$l1 = ($l4 + 442) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l1, ((($l4 + 480) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l1, 36);
$t88 = $l0; $t89 = 65535; if ($t88 < 0 || $t88 + 2 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255);
C9191::f9191(($l4 + 300) & 0xFFFFFFFF);
break 4;
} while (false);
$l10 = (($l4 + 480) & 0xFFFFFFFF) | 2;
__copy($__astroCompiler_M, ($l4 + 440) & 0xFFFFFFFF, $l10, 38);
$l11 = ((($l4 + 480) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
__copy($__astroCompiler_M, ((($l4 + 312) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, $l11, 88);
$t90 = $l4 + 312; $t91 = $l5; if ($t90 < 0 || $t90 + 2 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255);
__copy($__astroCompiler_M, (($l4 + 312) & 0xFFFFFFFF) | 2, ($l4 + 440) & 0xFFFFFFFF, 38);
$l12 = ($l9) ? 1204668 : 1204670;
$l13 = ($l9) ? 2 : 3;
C9180::f9180(($l4 + 300) & 0xFFFFFFFF, ($l4 + 312) & 0xFFFFFFFF);
$l14 = ((($l4 + 608) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l15 = (($l4 + 608) & 0xFFFFFFFF) | 2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t92 = $l1 + 5; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$l6 = ord($__astroCompiler_M[$t92]);
$t93 = $l1; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l5 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l5 + 28; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l7 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = $l5 + 24; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l8 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = $l5 + 20; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l16 = unpack('V', $__astroCompiler_M, $t96)[1];
C9176::f9176(($l4 + 480) & 0xFFFFFFFF, $l1, $l12, $l13);
do {
$t97 = $l4 + 480; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = ((unpack('V', $__astroCompiler_M, $t97)[1]) === 4294967295);
if ($t98) { break 1; }
$t99 = $l1 + 5; $t100 = $l6; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255);
$t101 = $l1; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l5 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = $l5 + 28; $t103 = $l7; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l5 + 24; $t105 = $l8; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l5 + 20; $t107 = $l16; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
} while (false);
$t108 = $l4 + 504; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l4 + 464; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l4 + 496; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l4 + 456; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l4 + 488; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l4 + 448; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l4 + 480; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$l17 = unpack('P', $__astroCompiler_M, $t117)[1];
$t118 = $l4 + 440; $t119 = $l17; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
C7422::f7422(($l4 + 440) & 0xFFFFFFFF);
do {
$t120 = ((($l17 & 0xFFFFFFFF)) !== 4294967295);
if ($t120) { break 1; }
C9187::f9187(($l4 + 480) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
$t121 = $l4 + 480; if ($t121 < 0 || $t121 + 2 > $__astroCompiler_N) __oob($t121);
$l5 = (ord($__astroCompiler_M[$t121]) | (ord($__astroCompiler_M[$t121 + 1]) << 8));
$t122 = ($l5 !== 65535);
if ($t122) { break 1; }
$l1 = ($l4 + 442) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l1, ((($l4 + 480) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l1, 36);
$t123 = $l0; $t124 = 65535; if ($t123 < 0 || $t123 + 2 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255);
C9191::f9191(($l4 + 300) & 0xFFFFFFFF);
break 6;
} while (false);
__copy($__astroCompiler_M, ($l4 + 440) & 0xFFFFFFFF, $l10, 38);
__copy($__astroCompiler_M, $l14, $l11, 88);
$t125 = $l4 + 608; $t126 = $l5; if ($t125 < 0 || $t125 + 2 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255);
__copy($__astroCompiler_M, $l15, ($l4 + 440) & 0xFFFFFFFF, 38);
C9180::f9180(($l4 + 300) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t127 = $l0; $t128 = 357; if ($t127 < 0 || $t127 + 2 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255);
$t129 = $l0 + 16; $t130 = $l9; if ($t129 < 0 || $t129 + 1 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255);
$t131 = $l4 + 300; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
$t132 = $l4 + 482; $t133 = unpack('P', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
__st64($__astroCompiler_M, $t132, $t133);
$t134 = $l4 + 480; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l0 + 2; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l4 + 308; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$t138 = $l4 + 490; $t139 = unpack('V', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l4 + 486; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
$t141 = $l0 + 8; $t142 = unpack('P', $__astroCompiler_M, $t140)[1]; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
break 3;
} while (false);
C7582::f7582(($l0 + 8) & 0xFFFFFFFF, $l7);
$t143 = $l0 + 4; $t144 = 4294967295; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
} while (false);
$t145 = $l0 + 36; $t146 = $l5; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l0 + 32; $t148 = $l6; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l0; $t150 = 65535; if ($t149 < 0 || $t149 + 2 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 736) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
