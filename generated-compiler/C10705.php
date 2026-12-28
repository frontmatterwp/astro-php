<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10705 {
public static function f10705($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C9176::f9176(($l2 + 96) & 0xFFFFFFFF, $l1, 1204436, 4);
do {
$t5 = $l2 + 96; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967295);
if ($t6) { break 1; }
$t7 = $l1 + 5; $t8 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 28; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 24; $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 20; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$t16 = $l2 + 96; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
C7422::f7422(($l2 + 96) & 0xFFFFFFFF);
do {
do {
$t17 = ($l4 === 4294967295);
if ($t17) { break 1; }
C9028::f9028($l1);
$t18 = C7522::f7522(8);
$l4 = $t18;
C7430::f7430(($l2 + 60) & 0xFFFFFFFF, $l1);
$t19 = $l2 + 64; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l10 = unpack('P', $__astroCompiler_M, $t19)[1];
do {
$t20 = $l2 + 60; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l3 === 4294967294);
if ($t21) { break 1; }
$t22 = $l2 + 88; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 28; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l2 + 80; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 20; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l2 + 72; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 12; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l0 + 4; $t32 = $l10; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l0; $t34 = $l3; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C70::f70($l4, 8, 4);
break 3;
} while (false);
$t35 = $l4; $t36 = $l10; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l2 + 20; $t38 = 1; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 16; $t40 = $l4; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 12; $t42 = 1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9028::f9028($l1);
C7511::f7511($l2, $l1);
$t43 = $l2 + 4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l8 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l2; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l9 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l1 + 5; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$l3 = ord($__astroCompiler_M[$t45]);
$t46 = $l1; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l4 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l4 + 28; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l5 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l4 + 24; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l6 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l4 + 20; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l7 = unpack('V', $__astroCompiler_M, $t49)[1];
C7555::f7555(($l2 + 60) & 0xFFFFFFFF, $l1);
do {
$t50 = $l2 + 60; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = ((unpack('V', $__astroCompiler_M, $t50)[1]) === 4294967295);
if ($t51) { break 1; }
$t52 = $l1 + 5; $t53 = $l3; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l4 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l4 + 28; $t56 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l4 + 24; $t58 = $l6; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l4 + 20; $t60 = $l7; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
} while (false);
$t61 = $l2 + 84; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l2 + 48; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l2 + 76; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l2 + 40; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l2 + 68; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l2 + 32; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l2 + 60; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$l10 = unpack('P', $__astroCompiler_M, $t70)[1];
$t71 = $l2 + 24; $t72 = $l10; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
C7422::f7422(($l2 + 24) & 0xFFFFFFFF);
C7624::f7624(($l2 + 60) & 0xFFFFFFFF, $l1);
do {
do {
$t73 = $l2 + 60; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = ((unpack('V', $__astroCompiler_M, $t73)[1]) === 4294967294);
if ($t74) { break 1; }
$t75 = ((($l10 & 0xFFFFFFFF)) === 4294967295);
if ($t75) { break 2; }
C7432::f7432(($l2 + 60) & 0xFFFFFFFF);
$t76 = $l2 + 20; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 12; $t78 = unpack('V', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l2 + 12; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 4; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l0; $t83 = 4294967294; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 5;
} while (false);
$t84 = $l2 + 64; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$l10 = unpack('P', $__astroCompiler_M, $t84)[1];
do {
$t85 = $l2 + 20; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l4 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l2 + 12; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = ($l4 !== (unpack('V', $__astroCompiler_M, $t86)[1]));
if ($t87) { break 1; }
C10739::f10739(($l2 + 12) & 0xFFFFFFFF);
} while (false);
$t88 = $l2 + 16; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = (((unpack('V', $__astroCompiler_M, $t88)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t90 = $l10; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l2 + 20; $t92 = ($l4 + 1) & 0xFFFFFFFF; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t93 = $l0 + 28; $t94 = $l9; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0; $t96 = 73014444031; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l0 + 32; $t98 = $l8; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
C7432::f7432(($l2 + 60) & 0xFFFFFFFF);
C9519::f9519(($l2 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t99 = $l0; $t100 = -2; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
} while (false);
$__astroCompiler_G0 = ($l2 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
