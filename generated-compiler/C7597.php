<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7597 {
public static function f7597($l0, $l1, $l2) {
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
$l15 = 0;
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
$l6 = $l4 & 255;
$t9 = $l3 + 12; $t10 = 2113664 >> ((($l6 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
C7626::f7626(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t11 = $l3 + 84; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l12 = unpack('P', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 80; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
do {
do {
do {
do {
$t13 = $l3 + 76; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l4 === 4294967294);
if ($t14) { break 1; }
$t15 = $l3 + 108; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l7 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l3 + 104; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l3 + 100; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l9 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l3 + 92; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$l13 = unpack('P', $__astroCompiler_M, $t18)[1];
break 2;
} while (false);
$t19 = $l3 + 56; $t20 = $l12; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l3 + 52; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C7555::f7555(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$l4 = 4294967295;
do {
do {
$t23 = $l3 + 76; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l10 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l10 === 4294967295);
if ($t24) { break 1; }
$t25 = $l3 + 104; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l7 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l3 + 100; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l8 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l3 + 96; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l9 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l3 + 88; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$l13 = unpack('P', $__astroCompiler_M, $t28)[1];
$t29 = $l3 + 80; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$l12 = unpack('P', $__astroCompiler_M, $t29)[1];
$l1 = $l10;
break 2;
} while (false);
C7626::f7626(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t30 = $l3 + 84; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$l14 = unpack('P', $__astroCompiler_M, $t30)[1];
$t31 = $l3 + 80; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l10 = unpack('V', $__astroCompiler_M, $t31)[1];
do {
$t32 = $l3 + 76; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l4 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = ($l4 === 4294967294);
if ($t33) { break 1; }
$t34 = $l3 + 108; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l7 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l3 + 104; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l8 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l3 + 100; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l9 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l3 + 92; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$l13 = unpack('P', $__astroCompiler_M, $t37)[1];
$l12 = $l14;
$l1 = $l10;
break 2;
} while (false);
$t38 = $l3 + 64; $t39 = $l10; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 68; $t41 = $l14; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
C7555::f7555(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$l4 = 4294967295;
do {
do {
$t42 = $l3 + 76; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l11 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = ($l11 === 4294967295);
if ($t43) { break 1; }
$t44 = $l3 + 104; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l7 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l3 + 100; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l8 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l3 + 96; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l9 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l3 + 88; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$l13 = unpack('P', $__astroCompiler_M, $t47)[1];
$t48 = $l3 + 80; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$l12 = unpack('P', $__astroCompiler_M, $t48)[1];
$l1 = $l11;
break 2;
} while (false);
C7626::f7626(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t49 = $l3 + 84; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$l15 = unpack('P', $__astroCompiler_M, $t49)[1];
$t50 = $l3 + 80; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l11 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l3 + 76; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l4 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l4 === 4294967294);
if ($t52) { break 4; }
$t53 = $l3 + 108; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l7 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l3 + 104; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l8 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l3 + 100; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l9 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 92; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$l13 = unpack('P', $__astroCompiler_M, $t56)[1];
$l12 = $l15;
$l1 = $l11;
} while (false);
C7614::f7614(($l3 + 64) & 0xFFFFFFFF);
} while (false);
C7613::f7613(($l3 + 52) & 0xFFFFFFFF);
} while (false);
$t57 = $l0 + 36; $t58 = $l7; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l0 + 32; $t60 = $l8; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 28; $t62 = $l9; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 20; $t64 = $l13; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l0 + 12; $t66 = $l12; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l0 + 8; $t68 = $l1; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 4; $t70 = $l4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0; $t72 = 1; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
break 2;
} while (false);
$t73 = $l3 + 44; $t74 = $l15; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l3 + 40; $t76 = $l11; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l3 + 32; $t78 = $l12; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l3 + 20; $t80 = ($l14 & 0xFFFFFFFF); if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 16; $t82 = $l10; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 24; $t84 = ($l1 << (32 & 63)) | (__shru64($l14, 32)); if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
C9721::f9721(($l3 + 76) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t85 = $l3 + 76; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l1 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = ($l1 === 4294967295);
if ($t86) { break 1; }
$t87 = $l3 + 96; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 28; $t89 = unpack('V', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l3 + 88; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 20; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l3 + 80; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 12; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l3 + 100; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l0 + 32; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l0 + 8; $t100 = $l1; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0; $t102 = -4294967295; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
C7613::f7613(($l3 + 28) & 0xFFFFFFFF);
C7614::f7614(($l3 + 16) & 0xFFFFFFFF);
C7613::f7613(($l3 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, 36);
$t103 = $l0; $t104 = 0; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
} while (false);
do {
$t105 = $l3 + 13; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$l0 = ord($__astroCompiler_M[$t105]);
$t106 = ($l0 === 255);
if ($t106) { break 1; }
$t107 = $l3 + 8; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t107)[1]);
} while (false);
C11463::f11463($l6, $l5);
$__astroCompiler_G0 = ($l3 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
