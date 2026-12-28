<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7456 {
public static function f7456($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7457::f7457($l2, $l1);
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
do {
do {
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 === 4294967294);
if ($t2) { break 1; }
$t3 = $l2 + 28; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 28; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l2 + 21; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 21; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l2 + 13; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 13; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l2 + 5; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 5; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l0; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = $l1 + 5; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l5 = ord($__astroCompiler_M[$t19]);
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 28; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l4 + 24; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l4 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
C7457::f7457(($l2 + 36) & 0xFFFFFFFF, $l1);
do {
$t24 = $l2 + 36; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((unpack('V', $__astroCompiler_M, $t24)[1]) === 4294967294);
if ($t25) { break 1; }
$t26 = $l1 + 5; $t27 = $l5; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l5 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l5 + 28; $t30 = $l6; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l5 + 24; $t32 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5 + 20; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
} while (false);
do {
$t35 = $l2 + 36; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((unpack('V', $__astroCompiler_M, $t35)[1]) !== 4294967294);
if ($t36) { break 1; }
$t37 = $l1 + 5; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l5 = ord($__astroCompiler_M[$t37]);
$t38 = $l1; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l4 + 28; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l6 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l4 + 24; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l7 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l4 + 20; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l8 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l2 + 40; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$l4 = ord($__astroCompiler_M[$t42]);
C7457::f7457(($l2 + 72) & 0xFFFFFFFF, $l1);
do {
$t43 = $l2 + 72; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = ((unpack('V', $__astroCompiler_M, $t43)[1]) === 4294967294);
if ($t44) { break 1; }
$t45 = $l1 + 5; $t46 = $l5; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
$t47 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l5 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l5 + 28; $t49 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l5 + 24; $t51 = $l7; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l5 + 20; $t53 = $l8; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
} while (false);
do {
$t54 = $l2 + 72; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('V', $__astroCompiler_M, $t54)[1]) !== 4294967294);
if ($t55) { break 1; }
$t56 = $l1 + 5; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$l6 = ord($__astroCompiler_M[$t56]);
$t57 = $l1; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l5 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l5 + 28; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l7 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l5 + 24; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l8 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l5 + 20; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l9 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l2 + 76; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$l5 = ord($__astroCompiler_M[$t61]);
C7457::f7457(($l2 + 108) & 0xFFFFFFFF, $l1);
do {
$t62 = $l2 + 108; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = ((unpack('V', $__astroCompiler_M, $t62)[1]) === 4294967294);
if ($t63) { break 1; }
$t64 = $l1 + 5; $t65 = $l6; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
$t66 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l1 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l1 + 28; $t68 = $l7; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 24; $t70 = $l8; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l1 + 20; $t72 = $l9; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
} while (false);
do {
$t73 = $l2 + 108; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = ((unpack('V', $__astroCompiler_M, $t73)[1]) !== 4294967294);
if ($t74) { break 1; }
$t75 = $l0; $t76 = 4294967294; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 112; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 4; $t79 = (((($l4 << (8 & 31)) & 0xFFFFFFFF) | $l3) | (($l5 << (16 & 31)) & 0xFFFFFFFF)) | (((ord($__astroCompiler_M[$t77])) << (24 & 31)) & 0xFFFFFFFF); if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 4;
} while (false);
$t80 = $l0; $t81 = 4294967294; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0 + 4; $t83 = (((($l4 << (24 & 31)) & 0xFFFFFFFF) | $l3) | (($l4 << (8 & 31)) & 0xFFFFFFFF)) | (($l5 << (16 & 31)) & 0xFFFFFFFF); if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
C7435::f7435(($l2 + 108) & 0xFFFFFFFF);
break 3;
} while (false);
$t84 = $l0; $t85 = 4294967294; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 4; $t87 = (((($l3 << (16 & 31)) & 0xFFFFFFFF) | (($l4 << (24 & 31)) & 0xFFFFFFFF)) | (($l4 << (8 & 31)) & 0xFFFFFFFF)) | $l3; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
C7435::f7435(($l2 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
$t88 = $l0; $t89 = 4294967294; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 4; $t91 = (((($l3 << (16 & 31)) & 0xFFFFFFFF) | (($l3 << (24 & 31)) & 0xFFFFFFFF)) | (($l3 << (8 & 31)) & 0xFFFFFFFF)) | $l3; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
C7435::f7435(($l2 + 36) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
