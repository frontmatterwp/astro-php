<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9808 {
public static function f9808($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C10882::f10882(($l4 + 56) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 60; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l4 + 32; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l4 + 68; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l4 + 40; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l4 + 76; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l4 + 48; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
$t9 = $l4 + 56; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l5 === 4294967294);
if ($t10) { break 1; }
$t11 = $l4 + 88; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 36; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 80; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 28; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l4 + 48; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 24; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 40; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 16; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l4 + 32; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l0 + 4; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = 4294967294; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 2;
} while (false);
$t30 = $l4 + 32; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l4 + 8; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l4 + 40; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l4 + 16; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l4 + 48; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l4 + 24; $t38 = unpack('V', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4 + 40; $t40 = 0; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l4 + 32; $t42 = 17179869184; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9108::f9108(($l4 + 56) & 0xFFFFFFFF, $l1);
do {
$t43 = $l4 + 56; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = ((unpack('V', $__astroCompiler_M, $t43)[1]) === 4294967294);
if ($t44) { break 1; }
C7435::f7435(($l4 + 56) & 0xFFFFFFFF);
$t45 = $l1 + 5; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$l6 = ord($__astroCompiler_M[$t45]);
$t46 = $l1; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l5 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l5 + 28; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l7 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l5 + 24; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l8 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l5 + 20; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l9 = unpack('V', $__astroCompiler_M, $t49)[1];
C7555::f7555(($l4 + 96) & 0xFFFFFFFF, $l1);
$l5 = 4294967295;
do {
$t50 = $l4 + 96; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = ((unpack('V', $__astroCompiler_M, $t50)[1]) === 4294967295);
if ($t51) { break 1; }
$t52 = $l1 + 5; $t53 = $l6; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l6 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l6 + 28; $t56 = $l7; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l6 + 24; $t58 = $l8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l6 + 20; $t60 = $l9; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
} while (false);
$t61 = $l4 + 96; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l6 = unpack('V', $__astroCompiler_M, $t61)[1];
C7422::f7422(($l4 + 96) & 0xFFFFFFFF);
$t62 = ($l6 !== 4294967295);
if ($t62) { break 3; }
C9198::f9198(($l4 + 56) & 0xFFFFFFFF, $l1, $l2, ($l3 + 1) & 0xFFFFFFFF);
$t63 = $l4 + 64; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$l10 = unpack('P', $__astroCompiler_M, $t63)[1];
$t64 = $l4 + 60; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l5 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l4 + 56; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l6 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = ($l6 === 4294967294);
if ($t66) { break 3; }
$t67 = $l4 + 88; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 36; $t69 = unpack('V', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l4 + 80; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 28; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l4 + 72; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 20; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l0 + 12; $t77 = $l10; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l0 + 8; $t79 = $l5; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0 + 4; $t81 = $l6; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0; $t83 = 4294967294; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
C9503::f9503(($l4 + 32) & 0xFFFFFFFF);
C9628::f9628(($l4 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
$t84 = $l4 + 60; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l6 = unpack('V', $__astroCompiler_M, $t84)[1];
do {
$t85 = $l4 + 40; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l5 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l4 + 32; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = ($l5 !== (unpack('V', $__astroCompiler_M, $t86)[1]));
if ($t87) { break 1; }
C10489::f10489(($l4 + 32) & 0xFFFFFFFF);
} while (false);
$t88 = $l4 + 36; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = (((unpack('V', $__astroCompiler_M, $t88)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t90 = $l6; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l4 + 40; $t92 = ($l5 + 1) & 0xFFFFFFFF; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
C7435::f7435(($l4 + 56) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t93 = $l4 + 8; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l0; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l4 + 16; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l0 + 8; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l0 + 36; $t100 = $l10; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l0 + 32; $t102 = $l5; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l4 + 24; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = $l4 + 72; $t105 = unpack('V', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l4 + 32; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l4 + 76; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l4 + 72; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 16; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l4 + 40; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = $l4 + 84; $t114 = unpack('V', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l4 + 80; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l0 + 24; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
} while (false);
$__astroCompiler_G0 = ($l4 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
