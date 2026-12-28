<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9826 {
public static function f9826($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 208) & 0xFFFFFFFF;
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
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 8; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = $l4 & 255;
$t9 = $l3 + 12; $t10 = 2113664 >> ((($l5 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l1 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l1 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
C9176::f9176(($l3 + 176) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 1211184, 4);
do {
$t14 = $l3 + 176; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) === 4294967295);
if ($t15) { break 1; }
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l8 + 28; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8 + 24; $t20 = $l6; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l8 + 20; $t22 = $l7; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 13; $t24 = 255; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
} while (false);
$t25 = $l3 + 176; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
C7422::f7422(($l3 + 176) & 0xFFFFFFFF);
do {
do {
do {
$t26 = ($l4 === 4294967295);
if ($t26) { break 1; }
$t27 = $l3 + 64; $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
break 2;
} while (false);
C7437::f7437(($l3 + 108) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t29 = $l3 + 112; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l3 + 144; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l3 + 120; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 152; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
do {
$t35 = $l3 + 108; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l4 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l4 === 4294967294);
if ($t36) { break 1; }
$t37 = $l3 + 140; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l3 + 60; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 132; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 52; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l3 + 124; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 44; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l3 + 144; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l3 + 32; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l3 + 152; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l3 + 40; $t51 = unpack('V', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 3;
} while (false);
$t52 = $l3 + 144; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l3 + 64; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l3 + 152; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l3 + 72; $t57 = unpack('V', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
} while (false);
C7549::f7549(($l3 + 108) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$l4 = 4294967295;
$t58 = $l3 + 116; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l6 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l3 + 112; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l7 = unpack('V', $__astroCompiler_M, $t59)[1];
do {
do {
do {
$t60 = $l3 + 108; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l8 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = ($l8 === 4294967295);
if ($t61) { break 1; }
$t62 = $l3 + 128; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l3 + 52; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l3 + 120; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l3 + 44; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l3 + 136; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l3 + 60; $t70 = unpack('V', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l3 + 40; $t72 = $l6; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l3 + 36; $t74 = $l7; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l3 + 32; $t76 = $l8; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l3 + 64; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$l6 = ord($__astroCompiler_M[$t77]);
$t78 = ($l6 === 5);
if ($t78) { break 2; }
$t79 = ($l6 === 255);
if ($t79) { break 4; }
C8883::f8883(($l3 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
$t80 = $l3 + 84; $t81 = $l6; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l3 + 80; $t83 = $l7; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
do {
do {
$t84 = $l3 + 64; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$l4 = ord($__astroCompiler_M[$t84]);
$t85 = ($l4 === 5);
if ($t85) { break 1; }
$l4 = (int)(($l4 === 255));
C9827::f9827(($l3 + 28) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l2, ($l3 + 80) & 0xFFFFFFFF, ($l4) ? 0 : (($l3 + 64) & 0xFFFFFFFF));
C305::f305(($l3 + 80) & 0xFFFFFFFF);
$t86 = ($l4 === 0);
if ($t86) { break 2; }
break 4;
} while (false);
$t87 = $l3 + 68; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l6 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l3 + 88; $t89 = $l6; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l3 + 72; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l7 = unpack('V', $__astroCompiler_M, $t90)[1];
$t91 = $l3 + 92; $t92 = $l7; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l3 + 8; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l4 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l4 + 20; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l8 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = $l4 + 24; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l9 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = $l4 + 28; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l10 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l3 + 13; if ($t97 < 0 || $t97 + 1 > $__astroCompiler_N) __oob($t97);
$l11 = ord($__astroCompiler_M[$t97]);
C9827::f9827(($l3 + 108) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l2, ($l3 + 80) & 0xFFFFFFFF, $l6);
$t98 = $l3 + 112; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l3 + 144; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l3 + 120; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l3 + 152; $t103 = unpack('V', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
do {
do {
$t104 = $l3 + 108; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l4 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = ($l4 === 4294967294);
if ($t105) { break 1; }
$t106 = $l3 + 140; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$t107 = $l3 + 60; $t108 = unpack('V', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l3 + 132; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l3 + 52; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l3 + 124; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l3 + 44; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l3 + 144; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l3 + 32; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
$t118 = $l3 + 152; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = $l3 + 40; $t120 = unpack('V', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
break 2;
} while (false);
$t121 = $l3 + 144; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l3 + 160; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
$t124 = $l3 + 152; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = $l3 + 168; $t126 = unpack('V', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l3 + 8; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l4 = unpack('V', $__astroCompiler_M, $t127)[1];
$t128 = $l4 + 28; $t129 = $l10; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l4 + 24; $t131 = $l9; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l4 + 20; $t133 = $l8; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l3 + 13; $t135 = $l11; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255);
C9827::f9827(($l3 + 108) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l2, ($l3 + 80) & 0xFFFFFFFF, $l7);
$t136 = $l3 + 112; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$t137 = $l3 + 96; $t138 = unpack('P', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
$t139 = $l3 + 120; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = $l3 + 104; $t141 = unpack('V', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
do {
$t142 = $l3 + 108; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l4 = unpack('V', $__astroCompiler_M, $t142)[1];
$t143 = ($l4 === 4294967294);
if ($t143) { break 1; }
$t144 = $l3 + 140; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = $l3 + 60; $t146 = unpack('V', $__astroCompiler_M, $t144)[1]; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l3 + 132; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$t148 = $l3 + 52; $t149 = unpack('P', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
$t150 = $l3 + 124; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
$t151 = $l3 + 44; $t152 = unpack('P', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
__st64($__astroCompiler_M, $t151, $t152);
$t153 = $l3 + 96; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l3 + 32; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l3 + 104; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$t157 = $l3 + 40; $t158 = unpack('V', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
C8883::f8883(($l3 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
$t159 = $l3 + 96; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l3 + 144; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l3 + 104; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$t163 = $l3 + 152; $t164 = unpack('V', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = C7522::f7522(12);
$l4 = $t165;
$t166 = $l3 + 168; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$t167 = $l4 + 8; $t168 = unpack('V', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l3 + 160; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l4; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = C7522::f7522(12);
$l6 = $t172;
$t173 = $l3 + 152; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$t174 = $l6 + 8; $t175 = unpack('V', $__astroCompiler_M, $t173)[1]; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l3 + 144; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l6; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
$t179 = $l3 + 40; $t180 = $l6; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l3 + 36; $t182 = $l4; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l3 + 32; $t184 = 5; if ($t183 < 0 || $t183 + 1 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255);
$l4 = 4294967294;
} while (false);
C8923::f8923(($l3 + 92) & 0xFFFFFFFF);
C8923::f8923(($l3 + 88) & 0xFFFFFFFF);
C305::f305(($l3 + 80) & 0xFFFFFFFF);
break 4;
} while (false);
C8883::f8883(($l3 + 64) & 0xFFFFFFFF);
break 2;
} while (false);
C8923::f8923((($l3 + 64) & 0xFFFFFFFF) | 4);
C8923::f8923(($l3 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
$t185 = $l3 + 28; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$l4 = unpack('V', $__astroCompiler_M, $t185)[1];
} while (false);
$t186 = $l3 + 32; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
$t187 = $l3 + 16; $t188 = unpack('P', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
__st64($__astroCompiler_M, $t187, $t188);
$t189 = $l3 + 40; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$t190 = $l3 + 24; $t191 = unpack('V', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$__astroCompiler_M[$t190] = chr($t191 & 255); $__astroCompiler_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroCompiler_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroCompiler_M[$t190 + 3] = chr(($t191 >> 24) & 255);
do {
do {
$t192 = ($l4 === 4294967294);
if ($t192) { break 1; }
$t193 = $l3 + 60; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$t194 = $l0 + 32; $t195 = unpack('V', $__astroCompiler_M, $t193)[1]; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l3 + 52; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
$t197 = $l0 + 24; $t198 = unpack('P', $__astroCompiler_M, $t196)[1]; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
__st64($__astroCompiler_M, $t197, $t198);
$t199 = $l3 + 44; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
$t200 = $l0 + 16; $t201 = unpack('P', $__astroCompiler_M, $t199)[1]; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
__st64($__astroCompiler_M, $t200, $t201);
$t202 = $l3 + 24; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$t203 = $l0 + 12; $t204 = unpack('V', $__astroCompiler_M, $t202)[1]; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255); $__astroCompiler_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroCompiler_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroCompiler_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l3 + 16; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
$t206 = $l0 + 4; $t207 = unpack('P', $__astroCompiler_M, $t205)[1]; if ($t206 < 0 || $t206 + 8 > $__astroCompiler_N) __oob($t206);
__st64($__astroCompiler_M, $t206, $t207);
$t208 = $l0; $t209 = $l4; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
break 2;
} while (false);
$t210 = $l3 + 16; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
$t211 = $l3 + 144; $t212 = unpack('P', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 8 > $__astroCompiler_N) __oob($t211);
__st64($__astroCompiler_M, $t211, $t212);
$t213 = $l3 + 24; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$t214 = $l3 + 152; $t215 = unpack('V', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$__astroCompiler_M[$t214] = chr($t215 & 255); $__astroCompiler_M[$t214 + 1] = chr(($t215 >> 8) & 255); $__astroCompiler_M[$t214 + 2] = chr(($t215 >> 16) & 255); $__astroCompiler_M[$t214 + 3] = chr(($t215 >> 24) & 255);
C9721::f9721(($l3 + 108) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t216 = $l3 + 108; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$l4 = unpack('V', $__astroCompiler_M, $t216)[1];
$t217 = ($l4 === 4294967295);
if ($t217) { break 1; }
$t218 = $l3 + 128; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$t219 = $l0 + 24; $t220 = unpack('V', $__astroCompiler_M, $t218)[1]; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255); $__astroCompiler_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroCompiler_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroCompiler_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l3 + 120; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
$t222 = $l0 + 16; $t223 = unpack('P', $__astroCompiler_M, $t221)[1]; if ($t222 < 0 || $t222 + 8 > $__astroCompiler_N) __oob($t222);
__st64($__astroCompiler_M, $t222, $t223);
$t224 = $l3 + 112; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
$t225 = $l0 + 8; $t226 = unpack('P', $__astroCompiler_M, $t224)[1]; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
__st64($__astroCompiler_M, $t225, $t226);
$t227 = $l3 + 132; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
$t228 = $l0 + 28; $t229 = unpack('P', $__astroCompiler_M, $t227)[1]; if ($t228 < 0 || $t228 + 8 > $__astroCompiler_N) __oob($t228);
__st64($__astroCompiler_M, $t228, $t229);
$t230 = $l0 + 4; $t231 = $l4; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$__astroCompiler_M[$t230] = chr($t231 & 255); $__astroCompiler_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroCompiler_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroCompiler_M[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l0; $t233 = 4294967295; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
$__astroCompiler_M[$t232] = chr($t233 & 255); $__astroCompiler_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroCompiler_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroCompiler_M[$t232 + 3] = chr(($t233 >> 24) & 255);
C8883::f8883(($l3 + 144) & 0xFFFFFFFF);
break 2;
} while (false);
$t234 = $l3 + 152; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$t235 = $l0 + 12; $t236 = unpack('V', $__astroCompiler_M, $t234)[1]; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$__astroCompiler_M[$t235] = chr($t236 & 255); $__astroCompiler_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroCompiler_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroCompiler_M[$t235 + 3] = chr(($t236 >> 24) & 255);
$t237 = $l3 + 144; if ($t237 < 0 || $t237 + 8 > $__astroCompiler_N) __oob($t237);
$t238 = $l0 + 4; $t239 = unpack('P', $__astroCompiler_M, $t237)[1]; if ($t238 < 0 || $t238 + 8 > $__astroCompiler_N) __oob($t238);
__st64($__astroCompiler_M, $t238, $t239);
$t240 = $l0; $t241 = 4294967294; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$__astroCompiler_M[$t240] = chr($t241 & 255); $__astroCompiler_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroCompiler_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroCompiler_M[$t240 + 3] = chr(($t241 >> 24) & 255);
} while (false);
do {
$t242 = $l3 + 13; if ($t242 < 0 || $t242 + 1 > $__astroCompiler_N) __oob($t242);
$l0 = ord($__astroCompiler_M[$t242]);
$t243 = ($l0 === 255);
if ($t243) { break 1; }
$t244 = $l3 + 8; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t244)[1]);
} while (false);
C11463::f11463($l5, $l1);
$__astroCompiler_G0 = ($l3 + 208) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
