<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7713 {
public static function f7713($l0, $l1, $l2) {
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
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l4);
$l4 = $t3;
$t4 = $l3 + 13; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 8; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l4 = $l4 & 255;
$t9 = $l3 + 12; $t10 = 2113664 >> ((($l4 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
C7801::f7801(($l3 + 28) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l6);
$t12 = $l3 + 32; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l9 = unpack('g', $__astroCompiler_M, $t12)[1];
do {
do {
do {
do {
$t13 = $l3 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l1 === 4294967294);
if ($t14) { break 1; }
$t15 = $l3 + 44; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 16; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l3 + 52; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l3 + 24; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 40; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l3 + 36; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l10 = unpack('g', $__astroCompiler_M, $t22)[1];
$t23 = $l3 + 56; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l3 + 60; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l8 = unpack('V', $__astroCompiler_M, $t24)[1];
$l2 = unpack('V', pack('g', $l9))[1];
break 2;
} while (false);
C7555::f7555(($l3 + 28) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$l1 = 4294967295;
do {
$t25 = $l3 + 28; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l2 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l2 === 4294967295);
if ($t26) { break 1; }
$t27 = $l3 + 40; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l3 + 16; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l3 + 48; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 24; $t32 = unpack('V', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 36; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l6 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l3 + 32; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l10 = unpack('g', $__astroCompiler_M, $t34)[1];
$t35 = $l3 + 52; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l7 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l3 + 56; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l8 = unpack('V', $__astroCompiler_M, $t36)[1];
break 2;
} while (false);
C7801::f7801(($l3 + 28) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l6);
$t37 = $l3 + 32; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l11 = unpack('g', $__astroCompiler_M, $t37)[1];
$t38 = $l3 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l1 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l1 === 4294967294);
if ($t39) { break 2; }
$t40 = $l3 + 44; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 16; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l3 + 52; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 24; $t45 = unpack('V', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 40; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l6 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l3 + 36; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l10 = unpack('g', $__astroCompiler_M, $t47)[1];
$t48 = $l3 + 56; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l7 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l3 + 60; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l8 = unpack('V', $__astroCompiler_M, $t49)[1];
$l2 = unpack('V', pack('g', $l11))[1];
} while (false);
$t50 = $l0 + 12; $t51 = $l6; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0 + 8; $t53 = $l10; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
__stb($__astroCompiler_M, $t52, pack('g', $t53));
$t54 = $l0 + 4; $t55 = $l2; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0; $t57 = $l1; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l3 + 16; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 16; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l3 + 24; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 24; $t63 = unpack('V', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 32; $t65 = $l8; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l0 + 28; $t67 = $l7; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = $l3 + 16; $t69 = 1; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = C11696::f11696($l9, $l11);
$t71 = $l3 + 20; $t72 = $t70; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
__stb($__astroCompiler_M, $t71, pack('g', $t72));
C9721::f9721(($l3 + 28) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t73 = $l3 + 28; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l1 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = ($l1 === 4294967295);
if ($t74) { break 1; }
$t75 = $l3 + 48; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 24; $t77 = unpack('V', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l3 + 40; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 16; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l3 + 32; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 8; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l3 + 52; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 28; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l0 + 4; $t88 = $l1; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0; $t90 = 4294967295; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
C7703::f7703(($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t91 = $l3 + 24; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 12; $t93 = unpack('V', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l3 + 16; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 4; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l0; $t98 = 4294967294; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
} while (false);
do {
$t99 = $l3 + 13; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$l0 = ord($__astroCompiler_M[$t99]);
$t100 = ($l0 === 255);
if ($t100) { break 1; }
$t101 = $l3 + 8; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t101)[1]);
} while (false);
C11463::f11463($l4, $l5);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
