<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8529 {
public static function f8529($l0, $l1, $l2) {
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
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l3 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l4);
$l4 = $t3;
$t4 = $l3 + 9; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 4; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l4 = $l4 & 255;
$t9 = $l3 + 8; $t10 = 2113664 >> ((($l4 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
C8611::f8611(($l3 + 44) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF);
do {
do {
do {
$t11 = $l3 + 44; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l5 === 4294967294);
if ($t12) { break 1; }
$t13 = $l3 + 60; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 24; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3 + 68; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 32; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l3 + 76; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l3 + 40; $t21 = unpack('V', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = $l3 + 48; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l10 = unpack('g', $__astroCompiler_M, $t22)[1];
$t23 = $l3 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l5 + 28; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l6 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l5 + 24; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l7 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l5 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l5 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l3 + 9; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l8 = ord($__astroCompiler_M[$t27]);
C7555::f7555(($l3 + 80) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF);
do {
do {
$t28 = $l3 + 80; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = ((unpack('V', $__astroCompiler_M, $t28)[1]) === 4294967295);
if ($t29) { break 1; }
$t30 = $l3 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l9 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l9 + 28; $t32 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l9 + 24; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l9 + 20; $t36 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l3 + 9; $t38 = $l8; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
C7422::f7422(($l3 + 80) & 0xFFFFFFFF);
$t39 = C11692::f11692($l10);
$l10 = $t39;
break 2;
} while (false);
C7422::f7422(($l3 + 80) & 0xFFFFFFFF);
C8611::f8611(($l3 + 44) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF);
do {
$t40 = $l3 + 44; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l5 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l5 === 4294967294);
if ($t41) { break 1; }
$t42 = $l3 + 60; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l3 + 24; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 68; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l3 + 32; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l3 + 76; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l3 + 40; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
break 3;
} while (false);
$t51 = $l3 + 48; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l11 = unpack('g', $__astroCompiler_M, $t51)[1];
$t52 = C11692::f11692($l10);
$t53 = C11692::f11692($l11);
$l10 = __f32(__fdiv($t52, $t53));
} while (false);
$t54 = $l3 + 16; $t55 = $l10; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
__stb($__astroCompiler_M, $t54, pack('g', $t55));
$t56 = $l3 + 12; $t57 = 1; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
C9721::f9721(($l3 + 44) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF);
do {
$t58 = $l3 + 44; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l5 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = ($l5 === 4294967295);
if ($t59) { break 1; }
$t60 = $l3 + 64; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 24; $t62 = unpack('V', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 56; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 16; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l3 + 48; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 8; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l3 + 68; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 28; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l0 + 4; $t73 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l0; $t75 = 4294967295; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
C7564::f7564(($l3 + 12) & 0xFFFFFFFF);
break 3;
} while (false);
$t76 = $l3 + 20; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 12; $t78 = unpack('V', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l3 + 12; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 4; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l0; $t83 = 4294967294; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 2;
} while (false);
$t84 = $l3 + 52; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l10 = unpack('g', $__astroCompiler_M, $t84)[1];
$t85 = $l3 + 48; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l6 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l3 + 56; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 12; $t88 = unpack('V', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 8; $t90 = $l10; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
__stb($__astroCompiler_M, $t89, pack('g', $t90));
$t91 = $l0 + 4; $t92 = $l6; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0; $t94 = $l5; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 24; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 16; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l3 + 32; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l0 + 24; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l3 + 40; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 32; $t103 = unpack('V', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
} while (false);
do {
$t104 = $l3 + 9; if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$l0 = ord($__astroCompiler_M[$t104]);
$t105 = ($l0 === 255);
if ($t105) { break 1; }
$t106 = $l3 + 4; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t106)[1]);
} while (false);
C11463::f11463($l4, $l1);
$__astroCompiler_G0 = ($l3 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
