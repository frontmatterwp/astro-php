<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8536 {
public static function f8536($l0, $l1, $l2) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l3 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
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
C8606::f8606(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l6);
$t12 = $l3 + 84; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l11 = unpack('P', $__astroCompiler_M, $t12)[1];
$t13 = $l3 + 80; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
do {
do {
do {
$t14 = $l3 + 76; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l2 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l2 === 4294967294);
if ($t15) { break 1; }
$t16 = $l3 + 108; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l3 + 104; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l7 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l3 + 100; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l3 + 92; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l12 = unpack('P', $__astroCompiler_M, $t19)[1];
break 2;
} while (false);
$t20 = $l3 + 56; $t21 = $l11; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l3 + 52; $t23 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C7555::f7555(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$l2 = 4294967295;
do {
do {
$t24 = $l3 + 76; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l9 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l9 === 4294967295);
if ($t25) { break 1; }
$t26 = $l3 + 104; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l3 + 100; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l7 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l3 + 96; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l8 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l3 + 88; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$l12 = unpack('P', $__astroCompiler_M, $t29)[1];
$t30 = $l3 + 80; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$l11 = unpack('P', $__astroCompiler_M, $t30)[1];
$l1 = $l9;
break 2;
} while (false);
C8606::f8606(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l6);
$t31 = $l3 + 84; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$l13 = unpack('P', $__astroCompiler_M, $t31)[1];
$t32 = $l3 + 80; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l9 = unpack('V', $__astroCompiler_M, $t32)[1];
do {
$t33 = $l3 + 76; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l2 === 4294967294);
if ($t34) { break 1; }
$t35 = $l3 + 108; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l3 + 104; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l7 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l3 + 100; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l8 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l3 + 92; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$l12 = unpack('P', $__astroCompiler_M, $t38)[1];
$l11 = $l13;
$l1 = $l9;
break 2;
} while (false);
$t39 = $l3 + 64; $t40 = $l9; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 68; $t42 = $l13; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
C7555::f7555(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$l2 = 4294967295;
do {
do {
$t43 = $l3 + 76; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l10 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = ($l10 === 4294967295);
if ($t44) { break 1; }
$t45 = $l3 + 104; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l6 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l3 + 100; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l7 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l3 + 96; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l8 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l3 + 88; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$l12 = unpack('P', $__astroCompiler_M, $t48)[1];
$t49 = $l3 + 80; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$l11 = unpack('P', $__astroCompiler_M, $t49)[1];
$l1 = $l10;
break 2;
} while (false);
C8606::f8606(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l6);
$t50 = $l3 + 84; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$l14 = unpack('P', $__astroCompiler_M, $t50)[1];
$t51 = $l3 + 80; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l10 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l3 + 76; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l2 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = ($l2 === 4294967294);
if ($t53) { break 4; }
$t54 = $l3 + 108; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l6 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l3 + 104; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l7 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 100; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l8 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l3 + 92; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$l12 = unpack('P', $__astroCompiler_M, $t57)[1];
$l11 = $l14;
$l1 = $l10;
} while (false);
C7564::f7564(($l3 + 64) & 0xFFFFFFFF);
} while (false);
C8519::f8519(($l3 + 52) & 0xFFFFFFFF);
} while (false);
$t58 = $l0 + 36; $t59 = $l6; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0 + 32; $t61 = $l7; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0 + 28; $t63 = $l8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 20; $t65 = $l12; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l0 + 12; $t67 = $l11; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l0 + 8; $t69 = $l1; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0 + 4; $t71 = $l2; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0; $t73 = 1; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
break 2;
} while (false);
$t74 = $l3 + 44; $t75 = $l14; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l3 + 40; $t77 = $l10; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l3 + 32; $t79 = $l11; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l3 + 20; $t81 = ($l13 & 0xFFFFFFFF); if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l3 + 16; $t83 = $l9; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l3 + 24; $t85 = ($l1 << (32 & 63)) | (__shru64($l13, 32)); if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
C9721::f9721(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t86 = $l3 + 76; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l1 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = ($l1 === 4294967295);
if ($t87) { break 1; }
$t88 = $l3 + 96; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 28; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l3 + 88; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 20; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l3 + 80; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 12; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l3 + 100; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 32; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l0 + 8; $t101 = $l1; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0; $t103 = -4294967295; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
C9670::f9670(($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, 36);
$t104 = $l0; $t105 = 0; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
} while (false);
do {
$t106 = $l3 + 13; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$l0 = ord($__astroCompiler_M[$t106]);
$t107 = ($l0 === 255);
if ($t107) { break 1; }
$t108 = $l3 + 8; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t108)[1]);
} while (false);
C11463::f11463($l4, $l5);
$__astroCompiler_G0 = ($l3 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
