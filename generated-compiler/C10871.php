<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10871 {
public static function f10871($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 8; $t2 = $l5; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l2; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 16; $t5 = $l6; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
do {
do {
do {
do {
do {
$t6 = C10176::f10176(($l3 + 8) & 0xFFFFFFFF);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = C10176::f10176(($l3 + 16) & 0xFFFFFFFF);
$t9 = $t8;
if ($t9) { break 2; }
$t10 = C10872::f10872(($l3 + 8) & 0xFFFFFFFF);
$t11 = ($t10 === 0);
if ($t11) { break 4; }
$t12 = C10873::f10873(($l3 + 16) & 0xFFFFFFFF);
$t13 = $t12;
if ($t13) { break 3; }
break 4;
} while (false);
$t14 = $l0; $t15 = $l6; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
C9022::f9022(($l3 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
$t16 = $l0; $t17 = $l5; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
C9022::f9022(($l3 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
C3381::f3381(($l3 + 8) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, 2);
$t18 = $l3 + 16; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('P', $__astroCompiler_M, $t18)[1];
$t19 = $l3 + 8; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('P', $__astroCompiler_M, $t19)[1];
} while (false);
$l7 = $l6 & 4294967295;
$l1 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
do {
$t20 = ((($l5 & 0xFFFFFFFF)) !== 50);
if ($t20) { break 1; }
$l2 = ((__shru64($l5, 32)) & 0xFFFFFFFF);
do {
$t21 = ($l7 !== 50);
if ($t21) { break 1; }
$t22 = $l3 + 28; $t23 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 60; $t25 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l3 + 56; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l3 + 48; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l1 + 8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 72; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l3 + 64; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
C7648::f7648(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF);
$t38 = C7522::f7522(12);
$l1 = $t38;
$t39 = $l3 + 40; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l1 + 8; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 32; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l1; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l0; $t46 = 50; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0 + 4; $t48 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C8885::f8885(($l3 + 60) & 0xFFFFFFFF);
C8885::f8885(($l3 + 28) & 0xFFFFFFFF);
break 3;
} while (false);
$t49 = $l3 + 60; $t50 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l3 + 48; $t52 = $l6; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
do {
do {
$t53 = $l2; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = unpack('V', $__astroCompiler_M, $t53)[1];
if ($t54) { break 1; }
$t55 = $l2 + 4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l1 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 32; $t57 = $l1; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l3 + 64; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
C10871::f10871($l0, ($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
C8035::f8035(($l3 + 32) & 0xFFFFFFFF);
$t61 = $l2; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = ((unpack('V', $__astroCompiler_M, $t61)[1]) === 0);
if ($t62) { break 2; }
C7614::f7614($l2);
break 2;
} while (false);
$t63 = $l2 + 8; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l3 + 72; $t65 = unpack('V', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l3 + 64; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = C7522::f7522(12);
$l2 = $t69;
$t70 = $l3 + 72; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l2 + 8; $t72 = unpack('V', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l3 + 64; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l2; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
C10552::f10552(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t76 = C7522::f7522(12);
$l4 = $t76;
$t77 = $l3 + 72; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l4 + 8; $t79 = unpack('V', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l3 + 64; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l4; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = C7522::f7522(12);
$l1 = $t83;
$t84 = $l1 + 8; $t85 = $l4; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l1 + 4; $t87 = $l2; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l1; $t89 = 2; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 4; $t91 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0; $t93 = 50; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
} while (false);
C8885::f8885(($l3 + 60) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t94 = ($l7 === 50);
if ($t94) { break 1; }
$t95 = $l3 + 32; $t96 = $l5; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l3 + 48; $t98 = $l6; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
C10552::f10552(($l3 + 64) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t99 = C7522::f7522(12);
$l2 = $t99;
$t100 = $l3 + 72; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l2 + 8; $t102 = unpack('V', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l3 + 64; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l2; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
C10552::f10552(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t106 = C7522::f7522(12);
$l4 = $t106;
$t107 = $l3 + 72; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = $l4 + 8; $t109 = unpack('V', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l3 + 64; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
$t111 = $l4; $t112 = unpack('P', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = C7522::f7522(12);
$l1 = $t113;
$t114 = $l1 + 8; $t115 = $l4; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l1 + 4; $t117 = $l2; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l1; $t119 = 2; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l0 + 4; $t121 = $l1; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l0; $t123 = 50; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
break 2;
} while (false);
$t124 = $l3 + 48; $t125 = $l5; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l3 + 60; $t127 = $l1; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
do {
do {
$t128 = $l1; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$t129 = ((unpack('V', $__astroCompiler_M, $t128)[1]) === 0);
if ($t129) { break 1; }
C10552::f10552(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t130 = C7522::f7522(12);
$l2 = $t130;
$t131 = $l3 + 72; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$t132 = $l2 + 8; $t133 = unpack('V', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l3 + 64; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l2; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l1 + 8; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$t138 = $l3 + 72; $t139 = unpack('V', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l1; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
$t141 = $l3 + 64; $t142 = unpack('P', $__astroCompiler_M, $t140)[1]; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
$t143 = C7522::f7522(12);
$l4 = $t143;
$t144 = $l3 + 72; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = $l4 + 8; $t146 = unpack('V', $__astroCompiler_M, $t144)[1]; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l3 + 64; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$t148 = $l4; $t149 = unpack('P', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
$t150 = C7522::f7522(12);
$l1 = $t150;
$t151 = $l1 + 8; $t152 = $l4; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l1 + 4; $t154 = $l2; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l1; $t156 = 2; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l0 + 4; $t158 = $l1; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l0; $t160 = 50; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
break 2;
} while (false);
$t161 = $l1 + 4; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$l2 = unpack('V', $__astroCompiler_M, $t161)[1];
$t162 = $l3 + 32; $t163 = $l2; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255); $__astroCompiler_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroCompiler_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroCompiler_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l2; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
$t165 = $l3 + 64; $t166 = unpack('P', $__astroCompiler_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
C10871::f10871($l0, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF);
C8035::f8035(($l3 + 32) & 0xFFFFFFFF);
$t167 = $l1; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$t168 = ((unpack('V', $__astroCompiler_M, $t167)[1]) === 0);
if ($t168) { break 1; }
C7614::f7614($l1);
} while (false);
C8885::f8885(($l3 + 60) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
