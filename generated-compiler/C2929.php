<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2929 {
public static function f2929($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l7 = ($__astroCompiler_G0 - 208) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
do {
do {
do {
$t0 = (($l3 & 255) === 255);
if ($t0) { break 1; }
$t1 = ($l2 === 0);
if ($t1) { break 2; }
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 20; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = $l7 + 176; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 24; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l7 + 180; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l1 + 32; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l7 + 188; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C3423::f3423(($l7 + 192) & 0xFFFFFFFF, ($l7 + 176) & 0xFFFFFFFF);
$t14 = $l1; $t15 = 2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l7 + 192; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l1 + 4; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l7 + 200; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l1 + 12; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
} while (false);
C2922::f2922($l1, $l5, $l6);
break 2;
} while (false);
do {
do {
do {
do {
$t22 = C6182::f6182($l5);
$l5 = $t22;
$t23 = $l5; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) !== 7);
if ($t24) { break 1; }
$t25 = $l5 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C2923::f2923(($l7 + 144) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t25)[1], $l6);
$t26 = $l7 + 144; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = unpack('V', $__astroCompiler_M, $t26)[1];
if ($t27) { break 2; }
} while (false);
C1314::f1314(($l7 + 160) & 0xFFFFFFFF, $l5, $l6);
$t28 = ($l2 === 0);
if ($t28) { break 3; }
$t29 = $l6 + 212; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = (((ord($__astroCompiler_M[$t29])) & 1) === 0);
if ($t30) { break 2; }
break 3;
} while (false);
do {
$t31 = $l5 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = C1162::f1162(((unpack('V', $__astroCompiler_M, $t31)[1]) + 8) & 0xFFFFFFFF, 1099660);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
$t34 = $l6 + 352; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C2856::f2856(unpack('V', $__astroCompiler_M, $t34)[1]);
$l2 = $t35;
$t36 = $l6 + 352; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C2616::f2616(($l7 + 88) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t36)[1]);
$t37 = $l7 + 88; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l3 = ord($__astroCompiler_M[$t37]);
$t38 = $l6 + 352; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l7 + 92; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l7 + 204; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l7 + 200; $t43 = $l3; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = $l7 + 196; $t45 = $l2; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l7 + 192; $t47 = 2; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
C1141::f1141(($l7 + 176) & 0xFFFFFFFF, $l4, ($l7 + 192) & 0xFFFFFFFF);
$t48 = $l6 + 352; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
C2755::f2755(($l7 + 80) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t48)[1], 0, 0, ($l7 + 176) & 0xFFFFFFFF);
$t49 = $l7 + 84; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l5 + 4; $t51 = unpack('V', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l5; $t53 = 25; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
} while (false);
C1087::f1087(($l7 + 72) & 0xFFFFFFFF, ($l7 + 144) & 0xFFFFFFFF, $l6);
$t54 = $l7 + 76; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l5 = unpack('V', $__astroCompiler_M, $t54)[1];
do {
do {
$t55 = $l6 + 205; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = ord($__astroCompiler_M[$t55]);
if ($t56) { break 1; }
C1087::f1087(($l7 + 64) & 0xFFFFFFFF, ($l7 + 144) & 0xFFFFFFFF, $l6);
$t57 = $l7 + 68; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
C2920::f2920(($l7 + 56) & 0xFFFFFFFF, 7, $l5, unpack('V', $__astroCompiler_M, $t57)[1], $l6);
$l6 = 21;
$t58 = $l7 + 60; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l5 = unpack('V', $__astroCompiler_M, $t58)[1];
break 2;
} while (false);
C2917::f2917(($l7 + 48) & 0xFFFFFFFF, 7, $l5, $l6);
$l6 = 14;
$t59 = $l7 + 52; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l5 = unpack('V', $__astroCompiler_M, $t59)[1];
} while (false);
$t60 = $l1; $t61 = 2; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l7 + 144; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l1 + 4; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l7 + 152; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l1 + 12; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
break 4;
} while (false);
C2922::f2922($l1, $l5, $l6);
} while (false);
C1075::f1075(($l7 + 40) & 0xFFFFFFFF, ($l7 + 160) & 0xFFFFFFFF, $l6);
$t68 = $l5 + 4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l2 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l7 + 44; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l5 + 4; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l5; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$l3 = ord($__astroCompiler_M[$t72]);
$t73 = $l5; $t74 = 7; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255);
C1069::f1069(($l7 + 32) & 0xFFFFFFFF, ($l7 + 160) & 0xFFFFFFFF, $l6);
$t75 = $l7 + 36; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = C2924::f2924(unpack('V', $__astroCompiler_M, $t75)[1], $l3, $l2, $l6);
$l5 = $t76;
do {
do {
$t77 = $l6 + 205; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = ord($__astroCompiler_M[$t77]);
if ($t78) { break 1; }
C1075::f1075(($l7 + 24) & 0xFFFFFFFF, ($l7 + 160) & 0xFFFFFFFF, $l6);
$t79 = $l7 + 28; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
C2920::f2920(($l7 + 16) & 0xFFFFFFFF, 12, $l5, unpack('V', $__astroCompiler_M, $t79)[1], $l6);
$l6 = 21;
$t80 = $l7 + 20; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l5 = unpack('V', $__astroCompiler_M, $t80)[1];
break 2;
} while (false);
C2917::f2917(($l7 + 8) & 0xFFFFFFFF, 12, $l5, $l6);
$l6 = 14;
$t81 = $l7 + 12; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l5 = unpack('V', $__astroCompiler_M, $t81)[1];
} while (false);
$t82 = $l7 + 168; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l1 + 28; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l7 + 160; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l1 + 20; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
break 2;
} while (false);
$l2 = ($l1 + 20) & 0xFFFFFFFF;
do {
$t88 = $l1 + 20; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = unpack('V', $__astroCompiler_M, $t88)[1];
if ($t89) { break 1; }
C1314::f1314(($l7 + 192) & 0xFFFFFFFF, $l5, $l6);
$t90 = $l7 + 200; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l2 + 8; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l7 + 192; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l2; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l2; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = unpack('V', $__astroCompiler_M, $t96)[1];
if ($t97) { break 1; }
C11809::f11809(1099640);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1075::f1075(($l7 + 136) & 0xFFFFFFFF, $l2, $l6);
$t98 = $l5 + 4; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l1 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l7 + 140; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = $l5 + 4; $t101 = unpack('V', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l5; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$l8 = ord($__astroCompiler_M[$t102]);
$t103 = $l5; $t104 = 7; if ($t103 < 0 || $t103 + 1 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255);
C1069::f1069(($l7 + 128) & 0xFFFFFFFF, $l2, $l6);
$t105 = $l7 + 132; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$t106 = C2924::f2924(unpack('V', $__astroCompiler_M, $t105)[1], $l8, $l1, $l6);
C2917::f2917(($l7 + 120) & 0xFFFFFFFF, 12, $t106, $l6);
$t107 = $l7 + 124; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
C2921::f2921(($l7 + 112) & 0xFFFFFFFF, $l3, $l4, unpack('V', $__astroCompiler_M, $t107)[1], $l6);
$t108 = $l7 + 116; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l5 = unpack('V', $__astroCompiler_M, $t108)[1];
do {
$t109 = $l6 + 205; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$t110 = ord($__astroCompiler_M[$t109]);
if ($t110) { break 1; }
C1075::f1075(($l7 + 104) & 0xFFFFFFFF, $l2, $l6);
$t111 = $l7 + 108; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = C2919::f2919(unpack('V', $__astroCompiler_M, $t111)[1], $l6);
C2921::f2921(($l7 + 96) & 0xFFFFFFFF, 21, $l5, $t112, $l6);
$t113 = $l7 + 100; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l5 = unpack('V', $__astroCompiler_M, $t113)[1];
} while (false);
$l6 = 21;
} while (false);
$t114 = $l0; $t115 = $l6; if ($t114 < 0 || $t114 + 1 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255);
$t116 = $l0 + 4; $t117 = $l5; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$__astroCompiler_G0 = ($l7 + 208) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
