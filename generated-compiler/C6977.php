<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6977 {
public static function f6977($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C6982::f6982(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$t3 = ($l5 !== 254);
if ($t3) { break 1; }
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0; $t6 = 254; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = $l2 + 21; if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 28; $t11 = (ord($__astroCompiler_M[$t9]) | (ord($__astroCompiler_M[$t9 + 1]) << 8)); if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = $l2 + 23; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = $l2 + 30; $t14 = ord($__astroCompiler_M[$t12]); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
do {
$t15 = ($l5 === 255);
if ($t15) { break 1; }
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l7 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = C6920::f6920($l1, 45);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
C6982::f6982(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l9 = ord($__astroCompiler_M[$t21]);
$t22 = ($l9 !== 254);
if ($t22) { break 1; }
$t23 = $l2 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l0; $t25 = 254; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$t26 = $l0 + 4; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 3;
} while (false);
$t28 = $l2 + 21; if ($t28 < 0 || $t28 + 2 > $__astroCompiler_N) __oob($t28);
$t29 = $l2 + 24; $t30 = (ord($__astroCompiler_M[$t28]) | (ord($__astroCompiler_M[$t28 + 1]) << 8)); if ($t29 < 0 || $t29 + 2 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255);
$t31 = $l2 + 23; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = $l2 + 26; $t33 = ord($__astroCompiler_M[$t31]); if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = ($l9 === 255);
if ($t34) { break 1; }
$t35 = $l2 + 16; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l3 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l2 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l10 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l2 + 12; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l11 = unpack('V', $__astroCompiler_M, $t37)[1];
C7110::f7110($l2, $l8, $l7, $l10, $l11);
$t38 = $l2 + 4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l12 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l13 = unpack('V', $__astroCompiler_M, $t39)[1];
do {
do {
$t40 = ($l3 < $l6);
if ($t40) { break 1; }
do {
do {
$t41 = $l1 + 52; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l14 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l14 + 8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l4 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l4 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l1 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = ($l1 < 40);
if ($t44) { break 1; }
$l1 = (($l1 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t45 = $l4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = ($l1 < (unpack('V', $__astroCompiler_M, $t45)[1]));
if ($t46) { break 1; }
$t47 = $l4 + 16; $t48 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 2;
} while (false);
$t49 = C7214::f7214($l14, 4, 40);
$l1 = $t49;
$t50 = ($l1 === 0);
if ($t50) { break 3; }
} while (false);
$t51 = $l1 + 20; $t52 = $l5; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
$t53 = $l1 + 16; $t54 = $l6; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1 + 12; $t56 = $l7; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 8; $t58 = $l8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1 + 4; $t60 = $l12; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1; $t62 = $l13; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2 + 28; if ($t63 < 0 || $t63 + 2 > $__astroCompiler_N) __oob($t63);
$t64 = $l1 + 21; $t65 = (ord($__astroCompiler_M[$t63]) | (ord($__astroCompiler_M[$t63 + 1]) << 8)); if ($t64 < 0 || $t64 + 2 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255);
$t66 = $l2 + 30; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$t67 = $l1 + 23; $t68 = ord($__astroCompiler_M[$t66]); if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255);
$t69 = $l1 + 36; $t70 = $l9; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
$t71 = $l1 + 32; $t72 = $l3; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 28; $t74 = $l11; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l1 + 24; $t76 = $l10; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 24; if ($t77 < 0 || $t77 + 2 > $__astroCompiler_N) __oob($t77);
$t78 = $l1 + 37; $t79 = (ord($__astroCompiler_M[$t77]) | (ord($__astroCompiler_M[$t77 + 1]) << 8)); if ($t78 < 0 || $t78 + 2 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255);
$t80 = $l2 + 26; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$t81 = $l1 + 39; $t82 = ord($__astroCompiler_M[$t80]); if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
$t83 = $l0 + 4; $t84 = $l1; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0; $t86 = 0; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255);
break 4;
} while (false);
$t87 = C6976::f6976($l13, $l12, 1161625, 9);
$l1 = $t87;
$t88 = $l0; $t89 = 254; if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255);
$t90 = $l0 + 4; $t91 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
break 3;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t92 = $l1 + 24; $t93 = $l3; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l1 + 20; $t95 = $l4; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 4; $t97 = 0; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0; $t99 = 255; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
