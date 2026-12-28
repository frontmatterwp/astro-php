<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3078 {
public static function f3078($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l7 = ($__astroCompiler_G0 - 352) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
$l8 = 1;
$l9 = 1;
do {
$t0 = ($l4 === 0);
if ($t0) { break 1; }
C5931::f5931(($l7 + 240) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF);
$t1 = $l7 + 244; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l10 = ((unpack('V', $__astroCompiler_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF;
$l11 = 0;
$t2 = $l7 + 240; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l12 = unpack('V', $__astroCompiler_M, $t2)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = (int)(($l10 === 0));
$t3 = ($l10 === 0);
if ($t3) { break 2; }
do {
do {
$t4 = $l12; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l13 = ord($__astroCompiler_M[$t4]);
$t5 = ($l13 === 0);
if ($t5) { break 1; }
$l11 = $l13;
break 2;
} while (false);
$l14 = $l11 ^ 1;
$l11 = $l13;
$t6 = $l14 & 1;
if ($t6) { break 1; }
$l11 = 1;
$t7 = (($l12 + 4) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C6153::f6153(unpack('V', $__astroCompiler_M, $t7)[1]);
$t9 = $t8;
if ($t9) { break 3; }
} while (false);
$l12 = ($l12 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 69; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l15 = ord($__astroCompiler_M[$t10]);
$t11 = $l5 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 152; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l16 = ((int)(((ord($__astroCompiler_M[$t12])) !== 2))) & $l9;
$t13 = $l6 + 352; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C1137::f1137(($l7 + 272) & 0xFFFFFFFF, ($l16) ? 6 : (((unpack('V', $__astroCompiler_M, $t11)[1]) + 3) & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t13)[1]);
$l17 = 0;
$t14 = $l7 + 264; $t15 = 0; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l7 + 256; $t17 = 4; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l6 + 352; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l7 + 268; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l18 = 255;
do {
do {
$t21 = ($l4 === 0);
if ($t21) { break 1; }
$t22 = $l4 + 8; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l19 = ord($__astroCompiler_M[$t22]);
$t23 = ($l19 === 254);
if ($t23) { break 1; }
$t24 = $l4 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l20 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l4 + 20; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l10 === 0);
if ($t26) { break 2; }
$t27 = $l4 + 24; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l12 = unpack('V', $__astroCompiler_M, $t27)[1];
$l21 = ($l10 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t28 = $l7 + 252; $t29 = $l21; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l22 = $l16 | ((int)(($l12 !== 1)));
$l18 = 255;
$l17 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t30 = ($l10 === $l21);
if ($t30) { break 1; }
$t31 = (($l10 + 4) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l12 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l12 + 12; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l11 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l12 + 8; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l13 = ord($__astroCompiler_M[$t33]);
$t34 = $l12 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l14 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l8 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l10; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = ((ord($__astroCompiler_M[$t36])) === 0);
if ($t37) { break 2; }
do {
$t38 = $l1 + 66; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = ($l22 | (ord($__astroCompiler_M[$t38]))) & 1;
if ($t39) { break 1; }
$t40 = $l1 + 67; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$t41 = (((ord($__astroCompiler_M[$t40])) & 1) === 0);
if ($t41) { break 4; }
} while (false);
$t42 = (($l13 & 255) !== 23);
if ($t42) { break 9; }
break 8;
} while (false);
$t43 = $l7 + 248; $t44 = $l21; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l8 = (int)((($l18 & 255) === 255));
C1381::f1381(($l7 + 248) & 0xFFFFFFFF);
break 13;
} while (false);
$t45 = $l12 + 20; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l23 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l12 + 16; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$l12 = ord($__astroCompiler_M[$t46]);
do {
$t47 = (($l13 & 1) === 0);
if ($t47) { break 1; }
$t48 = $l6 + 352; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l13 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l7 + 336; $t50 = 0; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l7 + 328; $t52 = 4294967296; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l7 + 304; $t54 = 1110804; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l7 + 308; $t56 = 1610612768; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l7 + 300; $t58 = ($l7 + 328) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = C6787::f6787($l11, ($l7 + 300) & 0xFFFFFFFF);
$t60 = $t59;
if ($t60) { break 3; }
$t61 = $l7 + 336; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l24 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l7 + 296; $t63 = $l24; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l7 + 328; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l7 + 288; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l7 + 292; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
C2474::f2474(($l7 + 224) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t67)[1], $l24, $l13);
$t68 = $l7 + 228; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l24 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l7 + 224; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l25 = unpack('V', $__astroCompiler_M, $t69)[1];
C20::f20(($l7 + 288) & 0xFFFFFFFF);
$t70 = $l11; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l11 + 4; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
C1105::f1105(($l7 + 216) & 0xFFFFFFFF, $l13, unpack('V', $__astroCompiler_M, $t70)[1], unpack('V', $__astroCompiler_M, $t71)[1], $l25, $l24);
$l11 = 5;
$t72 = $l7 + 220; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l13 = unpack('V', $__astroCompiler_M, $t72)[1];
break 6;
} while (false);
$t73 = $l1 + 69; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$l13 = ord($__astroCompiler_M[$t73]);
$t74 = ($l13 !== 1);
if ($t74) { break 3; }
$t75 = $l1 + 66; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$t76 = (((ord($__astroCompiler_M[$t75])) & 1) === 0);
if ($t76) { break 3; }
$t77 = C2630::f2630(($l11 + 8) & 0xFFFFFFFF, 1099324);
$t78 = ($t77 === 0);
if ($t78) { break 3; }
$t79 = $l11; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = $l11 + 4; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
C2880::f2880(unpack('V', $__astroCompiler_M, $t79)[1], unpack('V', $__astroCompiler_M, $t80)[1], $l6);
break 4;
} while (false);
do {
$t81 = (($l13 & 255) !== 23);
if ($t81) { break 1; }
$t82 = C3079::f3079($l11);
$t83 = $t82;
if ($t83) { break 6; }
} while (false);
C2734::f2734(($l7 + 272) & 0xFFFFFFFF, $l13, $l11);
break 8;
} while (false);
C11813::f11813(1110844, 55, ($l7 + 351) & 0xFFFFFFFF, 1110828, 1110900);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t84 = ($l13 === 0);
if ($t84) { break 1; }
$t85 = $l1 + 67; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$t86 = (((ord($__astroCompiler_M[$t85])) & 1) === 0);
if ($t86) { break 1; }
$t87 = C2630::f2630(($l11 + 8) & 0xFFFFFFFF, 1099132);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
$t89 = $l11; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l11 + 4; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
C2872::f2872(unpack('V', $__astroCompiler_M, $t89)[1], unpack('V', $__astroCompiler_M, $t90)[1], $l6);
break 2;
} while (false);
$t91 = C2630::f2630(($l11 + 8) & 0xFFFFFFFF, 1101820);
$t92 = ($t91 === 0);
if ($t92) { break 1; }
do {
$t93 = (($l12 & 255) === 255);
if ($t93) { break 1; }
$t94 = ($l16 === 0);
if ($t94) { break 2; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l18 = $l12;
$l17 = $l23;
continue 8;
} while (false);
$t95 = $l11 + 4; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l13 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = $l11; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l24 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = C7057::f7057(1109522, 97);
$t98 = C6877::f6877($t97, $l24, $l13);
C2690::f2690($l6, $t98);
} while (false);
$t99 = $l11 + 8; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l13 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = $l11 + 12; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l24 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = C1012::f1012($l13, $l24, 45);
$l25 = $t101;
$t102 = $l11 + 4; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l26 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = $l11; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l27 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = $l6 + 352; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l28 = unpack('V', $__astroCompiler_M, $t104)[1];
do {
$t105 = $l25;
if ($t105) { break 1; }
$l11 = 64;
$t106 = C1111::f1111($l28, $l27, $l26, $l13, $l24);
$l13 = $t106;
break 2;
} while (false);
C1105::f1105(($l7 + 232) & 0xFFFFFFFF, $l28, $l27, $l26, $l13, $l24);
$l11 = 5;
$t107 = $l7 + 236; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l13 = unpack('V', $__astroCompiler_M, $t107)[1];
} while (false);
C3080::f3080(($l7 + 208) & 0xFFFFFFFF, $l1, $l12, $l23, $l6);
$t108 = $l6 + 352; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l7 + 208; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$t110 = $l7 + 212; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
C2654::f2654(($l7 + 200) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t108)[1], $l8, $l14, $l11, $l13, ord($__astroCompiler_M[$t109]), unpack('V', $__astroCompiler_M, $t110)[1]);
$t111 = $l7 + 204; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
C2734::f2734(($l7 + 256) & 0xFFFFFFFF, 0, unpack('V', $__astroCompiler_M, $t111)[1]);
break 4;
} while (false);
$t112 = C3079::f3079($l11);
$t113 = ($t112 === 0);
if ($t113) { break 2; }
} while (false);
$t114 = $l6 + 352; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = C2779::f2779(unpack('V', $__astroCompiler_M, $t114)[1], $l8, $l14, $l13, $l11);
C2734::f2734(($l7 + 256) & 0xFFFFFFFF, 1, $t115);
break 2;
} while (false);
$t116 = $l11 + 8; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l12 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = $l11 + 12; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
C1379::f1379(($l7 + 256) & 0xFFFFFFFF, $l12, ($l12 + (((unpack('V', $__astroCompiler_M, $t117)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l7);
} while (false);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = 255;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t118 = $l16;
if ($t118) { break 1; }
$t119 = $l4;
if ($t119) { break 2; }
break 8;
} while (false);
$t120 = $l5; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l10 = unpack('V', $__astroCompiler_M, $t120)[1];
$t121 = $l5 + 4; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l12 = unpack('V', $__astroCompiler_M, $t121)[1];
$t122 = $l6 + 352; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
C1137::f1137(($l7 + 328) & 0xFFFFFFFF, $l12, unpack('V', $__astroCompiler_M, $t122)[1]);
$t123 = $l7 + 312; $t124 = ($l10 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l7 + 308; $t126 = $l10; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l7 + 304; $t128 = $l6; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l7 + 300; $t130 = $l1; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
C1360::f1360(($l7 + 328) & 0xFFFFFFFF, ($l7 + 300) & 0xFFFFFFFF, $l7);
$t131 = $l7 + 328; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l10 = unpack('V', $__astroCompiler_M, $t131)[1];
$l12 = 0;
$t132 = $l7 + 332; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l13 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = $l13;
if ($t133 === 0) { break 5; } elseif ($t133 === 1) { break 2; } else { break 3; }
} while (false);
$t134 = $l1 + 66; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$t135 = ((ord($__astroCompiler_M[$t134])) === 0);
if ($t135) { break 5; }
$t136 = C2881::f2881($l6);
$t137 = ($t136 === 0);
if ($t137) { break 5; }
$t138 = $l6 + 352; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l10 = unpack('V', $__astroCompiler_M, $t138)[1];
$t139 = C1112::f1112($l10, 1099316, 6);
$l12 = $t139;
C2471::f2471(($l7 + 192) & 0xFFFFFFFF, $l10, 0, 0);
$t140 = $l7 + 196; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
C2654::f2654(($l7 + 184) & 0xFFFFFFFF, $l10, 0, 0, 64, $l12, 27, unpack('V', $__astroCompiler_M, $t140)[1]);
$t141 = $l7 + 188; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
C2734::f2734(($l7 + 256) & 0xFFFFFFFF, 0, unpack('V', $__astroCompiler_M, $t141)[1]);
break 5;
} while (false);
$t142 = (($l10 + 4) & 0xFFFFFFFF); if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l11 = unpack('V', $__astroCompiler_M, $t142)[1];
$t143 = $l10; if ($t143 < 0 || $t143 + 1 > $__astroCompiler_N) __oob($t143);
$l10 = ord($__astroCompiler_M[$t143]);
$l12 = 0;
break 2;
} while (false);
$t144 = $l6 + 352; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
C1182::f1182(($l7 + 300) & 0xFFFFFFFF, $l13, unpack('V', $__astroCompiler_M, $t144)[1]);
C1415::f1415(($l7 + 300) & 0xFFFFFFFF, $l10, ($l10 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l7);
$t145 = $l7 + 308; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l7 + 336; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l7 + 300; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l7 + 328; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l6 + 352; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
C1184::f1184(($l7 + 152) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t151)[1], $l2, $l3, ($l7 + 328) & 0xFFFFFFFF);
$t152 = $l7 + 156; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$l11 = unpack('V', $__astroCompiler_M, $t152)[1];
$l10 = 10;
$l12 = 1;
} while (false);
$t153 = $l6 + 352; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$t154 = C1112::f1112(unpack('V', $__astroCompiler_M, $t153)[1], 1101828, 8);
$l14 = $t154;
$t155 = $l6 + 352; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
C2654::f2654(($l7 + 144) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t155)[1], 0, 0, 64, $l14, $l10, $l11);
$t156 = $l7 + 148; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
C2734::f2734(($l7 + 256) & 0xFFFFFFFF, 0, unpack('V', $__astroCompiler_M, $t156)[1]);
} while (false);
$t157 = $l6 + 352; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
C2655::f2655(($l7 + 136) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t157)[1], $l2, $l3, ($l7 + 256) & 0xFFFFFFFF);
$l10 = 23;
$t158 = $l7 + 300; $t159 = 23; if ($t158 < 0 || $t158 + 1 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255);
$t160 = $l7 + 140; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l11 = unpack('V', $__astroCompiler_M, $t160)[1];
$t161 = $l7 + 304; $t162 = $l11; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
do {
$t163 = $l1 + 176; if ($t163 < 0 || $t163 + 1 > $__astroCompiler_N) __oob($t163);
$t164 = ((ord($__astroCompiler_M[$t163])) === 2);
if ($t164) { break 1; }
C3003::f3003($l7, $l7, ($l7 + 300) & 0xFFFFFFFF, $l6);
$t165 = $l7 + 304; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l11 = unpack('V', $__astroCompiler_M, $t165)[1];
$t166 = $l7 + 300; if ($t166 < 0 || $t166 + 1 > $__astroCompiler_N) __oob($t166);
$l10 = ord($__astroCompiler_M[$t166]);
} while (false);
C2734::f2734(($l7 + 272) & 0xFFFFFFFF, $l10, $l11);
do {
do {
do {
$t167 = ($l8 === 0);
if ($t167) { break 1; }
$t168 = (($l15 & 1) === 0);
if ($t168) { break 3; }
$t169 = $l6 + 352; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
C1159::f1159(($l7 + 120) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t169)[1]);
$t170 = $l7 + 124; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
C2734::f2734(($l7 + 272) & 0xFFFFFFFF, 28, unpack('V', $__astroCompiler_M, $t170)[1]);
break 2;
} while (false);
C3080::f3080(($l7 + 128) & 0xFFFFFFFF, $l1, $l18, $l17, $l6);
$t171 = $l7 + 128; if ($t171 < 0 || $t171 + 1 > $__astroCompiler_N) __oob($t171);
$t172 = $l7 + 132; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
C2734::f2734(($l7 + 272) & 0xFFFFFFFF, ord($__astroCompiler_M[$t171]), unpack('V', $__astroCompiler_M, $t172)[1]);
$t173 = (($l15 & 1) === 0);
if ($t173) { break 2; }
} while (false);
$t174 = $l6 + 352; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
C2785::f2785(($l7 + 112) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t174)[1], 0, 0, (int)(($l13 > 1)));
$t175 = $l7 + 116; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
C2734::f2734(($l7 + 272) & 0xFFFFFFFF, 0, unpack('V', $__astroCompiler_M, $t175)[1]);
} while (false);
$t176 = ($l4 === 0);
if ($t176) { break 3; }
do {
$t177 = $l1 + 67; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$t178 = ((ord($__astroCompiler_M[$t177])) === 0);
if ($t178) { break 1; }
$l10 = ($l1 + 156) & 0xFFFFFFFF;
C2873::f2873(($l7 + 104) & 0xFFFFFFFF, $l10, $l2, $l6);
$t179 = $l7 + 104; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$t180 = $l7 + 108; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$t181 = C2874::f2874($l10, unpack('V', $__astroCompiler_M, $t179)[1], unpack('V', $__astroCompiler_M, $t180)[1], $l6);
C2734::f2734(($l7 + 272) & 0xFFFFFFFF, 23, $t181);
} while (false);
$t182 = $l1 + 66; if ($t182 < 0 || $t182 + 1 > $__astroCompiler_N) __oob($t182);
$t183 = ((ord($__astroCompiler_M[$t182])) === 0);
if ($t183) { break 3; }
$t184 = C2881::f2881($l6);
$t185 = ($t184 === 0);
if ($t185) { break 3; }
$t186 = $l6 + 352; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
C2471::f2471(($l7 + 96) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t186)[1], 0, 0);
$t187 = $l7 + 100; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
C2734::f2734(($l7 + 272) & 0xFFFFFFFF, 27, unpack('V', $__astroCompiler_M, $t187)[1]);
break 3;
} while (false);
$t188 = $l1 + 67; if ($t188 < 0 || $t188 + 1 > $__astroCompiler_N) __oob($t188);
$t189 = ((ord($__astroCompiler_M[$t188])) === 0);
if ($t189) { break 1; }
$l10 = ($l1 + 156) & 0xFFFFFFFF;
C2873::f2873(($l7 + 176) & 0xFFFFFFFF, $l10, $l2, $l6);
$t190 = $l7 + 180; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$l12 = unpack('V', $__astroCompiler_M, $t190)[1];
$t191 = $l7 + 176; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$l11 = unpack('V', $__astroCompiler_M, $t191)[1];
$t192 = $l6 + 352; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = C1112::f1112(unpack('V', $__astroCompiler_M, $t192)[1], 1099124, 8);
$l13 = $t193;
$t194 = C2874::f2874($l10, $l11, $l12, $l6);
$l10 = $t194;
$t195 = $l6 + 352; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
C2654::f2654(($l7 + 168) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t195)[1], 0, 0, 64, $l13, 23, $l10);
$t196 = $l7 + 172; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
C2734::f2734(($l7 + 256) & 0xFFFFFFFF, 0, unpack('V', $__astroCompiler_M, $t196)[1]);
} while (false);
do {
do {
$t197 = $l7 + 260; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$t198 = ((unpack('V', $__astroCompiler_M, $t197)[1]) === 0);
if ($t198) { break 1; }
$t199 = $l6 + 352; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
C2655::f2655(($l7 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t199)[1], $l2, $l3, ($l7 + 256) & 0xFFFFFFFF);
$l10 = 23;
$t200 = $l7 + 300; $t201 = 23; if ($t200 < 0 || $t200 + 1 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255);
$t202 = $l7 + 164; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$l12 = unpack('V', $__astroCompiler_M, $t202)[1];
$t203 = $l7 + 304; $t204 = $l12; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255); $__astroCompiler_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroCompiler_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroCompiler_M[$t203 + 3] = chr(($t204 >> 24) & 255);
do {
$t205 = $l1 + 176; if ($t205 < 0 || $t205 + 1 > $__astroCompiler_N) __oob($t205);
$t206 = ((ord($__astroCompiler_M[$t205])) === 2);
if ($t206) { break 1; }
C3003::f3003($l7, $l7, ($l7 + 300) & 0xFFFFFFFF, $l6);
$t207 = $l7 + 304; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$l12 = unpack('V', $__astroCompiler_M, $t207)[1];
$t208 = $l7 + 300; if ($t208 < 0 || $t208 + 1 > $__astroCompiler_N) __oob($t208);
$l10 = ord($__astroCompiler_M[$t208]);
} while (false);
C2734::f2734(($l7 + 272) & 0xFFFFFFFF, $l10, $l12);
break 2;
} while (false);
$t209 = $l7 + 276; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$t210 = unpack('V', $__astroCompiler_M, $t209)[1];
if ($t210) { break 1; }
$t211 = $l6 + 352; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$t212 = C2783::f2783(unpack('V', $__astroCompiler_M, $t211)[1]);
C2734::f2734(($l7 + 272) & 0xFFFFFFFF, 1, $t212);
} while (false);
$t213 = $l5 + 4; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$l10 = unpack('V', $__astroCompiler_M, $t213)[1];
$t214 = $l5; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$l12 = unpack('V', $__astroCompiler_M, $t214)[1];
$t215 = $l7 + 308; $t216 = $l12; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255); $__astroCompiler_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroCompiler_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroCompiler_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$t217 = $l7 + 304; $t218 = $l6; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255); $__astroCompiler_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroCompiler_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroCompiler_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l7 + 300; $t220 = $l1; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255); $__astroCompiler_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroCompiler_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroCompiler_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l7 + 312; $t222 = ($l12 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
C1435::f1435(($l7 + 272) & 0xFFFFFFFF, ($l7 + 300) & 0xFFFFFFFF, $l7);
$l12 = 0;
} while (false);
$l11 = ($l1 + 76) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t223 = ($l19 === 255);
if ($t223) { break 1; }
do {
do {
do {
do {
$t224 = $l19;
if ($t224 === 0) { break 1; } elseif ($t224 === 1) { break 6; } elseif ($t224 === 2) { break 4; } elseif ($t224 === 3) { break 2; } elseif ($t224 === 4) { break 3; } else { break 1; }
} while (false);
$t225 = $l6 + 352; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$t226 = $l20; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$t227 = $l20 + 4; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$t228 = $l20 + 8; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$t229 = $l20 + 12; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
C1105::f1105(($l7 + 56) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t225)[1], unpack('V', $__astroCompiler_M, $t226)[1], unpack('V', $__astroCompiler_M, $t227)[1], unpack('V', $__astroCompiler_M, $t228)[1], unpack('V', $__astroCompiler_M, $t229)[1]);
$l10 = 5;
$t230 = $l7 + 60; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$l20 = unpack('V', $__astroCompiler_M, $t230)[1];
break 8;
} while (false);
C3081::f3081(($l7 + 80) & 0xFFFFFFFF, $l20, $l6);
$t231 = $l7 + 84; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$l20 = unpack('V', $__astroCompiler_M, $t231)[1];
$t232 = $l7 + 80; if ($t232 < 0 || $t232 + 1 > $__astroCompiler_N) __oob($t232);
$l10 = ord($__astroCompiler_M[$t232]);
break 7;
} while (false);
$t233 = $l6 + 352; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$t234 = $l20; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$t235 = $l20 + 4; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
C2471::f2471(($l7 + 88) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t233)[1], unpack('V', $__astroCompiler_M, $t234)[1], unpack('V', $__astroCompiler_M, $t235)[1]);
$l10 = 27;
$t236 = $l7 + 92; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$l20 = unpack('V', $__astroCompiler_M, $t236)[1];
break 6;
} while (false);
$t237 = $l1 + 70; if ($t237 < 0 || $t237 + 1 > $__astroCompiler_N) __oob($t237);
$t238 = ((ord($__astroCompiler_M[$t237])) === 0);
if ($t238) { break 4; }
$t239 = $l20 + 4; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$l10 = unpack('V', $__astroCompiler_M, $t239)[1];
$t240 = $l20; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$l13 = unpack('V', $__astroCompiler_M, $t240)[1];
$t241 = C7057::f7057(1109619, 150);
$t242 = C6877::f6877($t241, $l13, $l10);
C2690::f2690($l6, $t242);
break 4;
} while (false);
do {
do {
do {
$t243 = $l1 + 152; if ($t243 < 0 || $t243 + 1 > $__astroCompiler_N) __oob($t243);
$l10 = ord($__astroCompiler_M[$t243]);
$t244 = ((($l10 < 2)) ? 2 : (($l10 + 4294967294) & 0xFFFFFFFF)) & 255;
if ($t244 === 0) { break 1; } elseif ($t244 === 1) { break 2; } elseif ($t244 === 2) { break 3; } else { break 1; }
} while (false);
C2987::f2987(($l7 + 40) & 0xFFFFFFFF, ($l1 + 96) & 0xFFFFFFFF, $l6);
$t245 = $l7 + 44; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$l20 = unpack('V', $__astroCompiler_M, $t245)[1];
$t246 = $l7 + 40; if ($t246 < 0 || $t246 + 1 > $__astroCompiler_N) __oob($t246);
$l10 = ord($__astroCompiler_M[$t246]);
break 6;
} while (false);
C3082::f3082(($l7 + 300) & 0xFFFFFFFF, $l11, $l6);
C3083::f3083(($l7 + 48) & 0xFFFFFFFF, ($l7 + 300) & 0xFFFFFFFF, 1096106, 8, $l6);
$t247 = $l7 + 52; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$l20 = unpack('V', $__astroCompiler_M, $t247)[1];
$t248 = $l7 + 48; if ($t248 < 0 || $t248 + 1 > $__astroCompiler_N) __oob($t248);
$l10 = ord($__astroCompiler_M[$t248]);
break 5;
} while (false);
$l10 = ($l1 + 104) & 0xFFFFFFFF;
do {
$t249 = $l1 + 104; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$t250 = unpack('V', $__astroCompiler_M, $t249)[1];
if ($t250) { break 1; }
C2878::f2878(($l7 + 300) & 0xFFFFFFFF, $l11, 1096106, 8, $l6);
$t251 = $l7 + 308; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
$t252 = $l10 + 8; $t253 = unpack('P', $__astroCompiler_M, $t251)[1]; if ($t252 < 0 || $t252 + 8 > $__astroCompiler_N) __oob($t252);
__st64($__astroCompiler_M, $t252, $t253);
$t254 = $l7 + 300; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
$t255 = $l10; $t256 = unpack('P', $__astroCompiler_M, $t254)[1]; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
__st64($__astroCompiler_M, $t255, $t256);
$t257 = $l10; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$t258 = ((unpack('V', $__astroCompiler_M, $t257)[1]) === 0);
if ($t258) { break 3; }
} while (false);
C1071::f1071(($l7 + 300) & 0xFFFFFFFF, $l10, $l6);
$t259 = C1019::f1019($l6, ($l7 + 300) & 0xFFFFFFFF);
$l20 = $t259;
} while (false);
$l10 = 7;
break 3;
} while (false);
C11809::f11809(1099220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t260 = $l6 + 352; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$l10 = unpack('V', $__astroCompiler_M, $t260)[1];
$t261 = $l7 + 312; $t262 = 1; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$__astroCompiler_M[$t261] = chr($t262 & 255); $__astroCompiler_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroCompiler_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroCompiler_M[$t261 + 3] = chr(($t262 >> 24) & 255);
$t263 = $l7 + 308; $t264 = 1106536; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l20 + 36; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
$t266 = $l7 + 316; $t267 = unpack('P', $__astroCompiler_M, $t265)[1]; if ($t266 < 0 || $t266 + 8 > $__astroCompiler_N) __oob($t266);
__st64($__astroCompiler_M, $t266, $t267);
$t268 = $l20 + 16; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
$t269 = $l7 + 300; $t270 = unpack('P', $__astroCompiler_M, $t268)[1]; if ($t269 < 0 || $t269 + 8 > $__astroCompiler_N) __oob($t269);
__st64($__astroCompiler_M, $t269, $t270);
C1149::f1149(($l7 + 72) & 0xFFFFFFFF, $l10, ($l7 + 300) & 0xFFFFFFFF);
$t271 = $l6 + 352; if ($t271 < 0 || $t271 + 4 > $__astroCompiler_N) __oob($t271);
$t272 = $l20; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
$t273 = $l20 + 4; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$t274 = $l7 + 72; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$t275 = $l7 + 76; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
C1105::f1105(($l7 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t271)[1], unpack('V', $__astroCompiler_M, $t272)[1], unpack('V', $__astroCompiler_M, $t273)[1], unpack('V', $__astroCompiler_M, $t274)[1], unpack('V', $__astroCompiler_M, $t275)[1]);
$l10 = 5;
$t276 = $l7 + 68; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$l20 = unpack('V', $__astroCompiler_M, $t276)[1];
} while (false);
C2730::f2730(($l7 + 272) & 0xFFFFFFFF, 0, $l10, $l20);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t277 = $l1 + 152; if ($t277 < 0 || $t277 + 1 > $__astroCompiler_N) __oob($t277);
$l10 = ord($__astroCompiler_M[$t277]);
$t278 = ((($l10 < 2)) ? 2 : (($l10 + 4294967294) & 0xFFFFFFFF)) & 255;
if ($t278 === 0) { break 1; } elseif ($t278 === 1) { break 2; } elseif ($t278 === 2) { break 3; } else { break 1; }
} while (false);
C2987::f2987(($l7 + 8) & 0xFFFFFFFF, $l11, $l6);
$t279 = $l7 + 12; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$l10 = unpack('V', $__astroCompiler_M, $t279)[1];
$t280 = $l7 + 8; if ($t280 < 0 || $t280 + 1 > $__astroCompiler_N) __oob($t280);
$l12 = ord($__astroCompiler_M[$t280]);
break 9;
} while (false);
$t281 = $l9;
if ($t281) { break 6; }
$l10 = ($l1 + 88) & 0xFFFFFFFF;
do {
$t282 = $l1 + 88; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$t283 = unpack('V', $__astroCompiler_M, $t282)[1];
if ($t283) { break 1; }
$t284 = $l1 + 76; if ($t284 < 0 || $t284 + 4 > $__astroCompiler_N) __oob($t284);
$t285 = $l1 + 80; if ($t285 < 0 || $t285 + 4 > $__astroCompiler_N) __oob($t285);
$t286 = $l1 + 84; if ($t286 < 0 || $t286 + 4 > $__astroCompiler_N) __oob($t286);
C3084::f3084(($l7 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t284)[1], unpack('V', $__astroCompiler_M, $t285)[1], unpack('V', $__astroCompiler_M, $t286)[1]);
$t287 = $l7 + 24; if ($t287 < 0 || $t287 + 4 > $__astroCompiler_N) __oob($t287);
$t288 = $l7 + 28; if ($t288 < 0 || $t288 + 4 > $__astroCompiler_N) __oob($t288);
C3085::f3085(($l7 + 300) & 0xFFFFFFFF, 1101402, 5, unpack('V', $__astroCompiler_M, $t287)[1], unpack('V', $__astroCompiler_M, $t288)[1], 1, $l6);
$t289 = $l7 + 308; if ($t289 < 0 || $t289 + 8 > $__astroCompiler_N) __oob($t289);
$t290 = $l10 + 8; $t291 = unpack('P', $__astroCompiler_M, $t289)[1]; if ($t290 < 0 || $t290 + 8 > $__astroCompiler_N) __oob($t290);
__st64($__astroCompiler_M, $t290, $t291);
$t292 = $l7 + 300; if ($t292 < 0 || $t292 + 8 > $__astroCompiler_N) __oob($t292);
$t293 = $l10; $t294 = unpack('P', $__astroCompiler_M, $t292)[1]; if ($t293 < 0 || $t293 + 8 > $__astroCompiler_N) __oob($t293);
__st64($__astroCompiler_M, $t293, $t294);
$t295 = $l1 + 88; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$t296 = ((unpack('V', $__astroCompiler_M, $t295)[1]) === 0);
if ($t296) { break 3; }
} while (false);
C1071::f1071(($l7 + 300) & 0xFFFFFFFF, $l10, $l6);
$l10 = 13;
$l12 = 1099242;
break 7;
} while (false);
do {
$t297 = $l9;
if ($t297) { break 1; }
$l12 = ($l1 + 88) & 0xFFFFFFFF;
$t298 = $l1 + 88; if ($t298 < 0 || $t298 + 4 > $__astroCompiler_N) __oob($t298);
$t299 = unpack('V', $__astroCompiler_M, $t298)[1];
if ($t299) { break 5; }
$t300 = $l1 + 76; if ($t300 < 0 || $t300 + 4 > $__astroCompiler_N) __oob($t300);
$t301 = $l1 + 80; if ($t301 < 0 || $t301 + 4 > $__astroCompiler_N) __oob($t301);
$t302 = $l1 + 84; if ($t302 < 0 || $t302 + 4 > $__astroCompiler_N) __oob($t302);
C3084::f3084(($l7 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t300)[1], unpack('V', $__astroCompiler_M, $t301)[1], unpack('V', $__astroCompiler_M, $t302)[1]);
$t303 = $l7 + 32; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$t304 = $l7 + 36; if ($t304 < 0 || $t304 + 4 > $__astroCompiler_N) __oob($t304);
C2879::f2879(($l7 + 300) & 0xFFFFFFFF, 1099242, 13, unpack('V', $__astroCompiler_M, $t303)[1], unpack('V', $__astroCompiler_M, $t304)[1], $l6);
$t305 = $l7 + 308; if ($t305 < 0 || $t305 + 8 > $__astroCompiler_N) __oob($t305);
$t306 = $l12 + 8; $t307 = unpack('P', $__astroCompiler_M, $t305)[1]; if ($t306 < 0 || $t306 + 8 > $__astroCompiler_N) __oob($t306);
__st64($__astroCompiler_M, $t306, $t307);
$t308 = $l7 + 300; if ($t308 < 0 || $t308 + 8 > $__astroCompiler_N) __oob($t308);
$t309 = $l12; $t310 = unpack('P', $__astroCompiler_M, $t308)[1]; if ($t309 < 0 || $t309 + 8 > $__astroCompiler_N) __oob($t309);
__st64($__astroCompiler_M, $t309, $t310);
$t311 = $l1 + 88; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
$t312 = unpack('V', $__astroCompiler_M, $t311)[1];
if ($t312) { break 5; }
C11809::f11809(1099256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t313 = $l12;
if ($t313) { break 1; }
$l12 = ($l1 + 120) & 0xFFFFFFFF;
$t314 = $l1 + 120; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$t315 = unpack('V', $__astroCompiler_M, $t314)[1];
if ($t315) { break 5; }
do {
$t316 = $l10 & 1;
if ($t316) { break 1; }
C2878::f2878(($l7 + 300) & 0xFFFFFFFF, $l11, 1099180, 3, $l6);
$t317 = $l7 + 308; if ($t317 < 0 || $t317 + 8 > $__astroCompiler_N) __oob($t317);
$t318 = $l12 + 8; $t319 = unpack('P', $__astroCompiler_M, $t317)[1]; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
__st64($__astroCompiler_M, $t318, $t319);
$t320 = $l7 + 300; if ($t320 < 0 || $t320 + 8 > $__astroCompiler_N) __oob($t320);
$t321 = $l12; $t322 = unpack('P', $__astroCompiler_M, $t320)[1]; if ($t321 < 0 || $t321 + 8 > $__astroCompiler_N) __oob($t321);
__st64($__astroCompiler_M, $t321, $t322);
break 5;
} while (false);
C2877::f2877($l11, $l6);
break 4;
} while (false);
$l12 = ($l1 + 136) & 0xFFFFFFFF;
$t323 = $l1 + 136; if ($t323 < 0 || $t323 + 4 > $__astroCompiler_N) __oob($t323);
$t324 = unpack('V', $__astroCompiler_M, $t323)[1];
if ($t324) { break 4; }
do {
$t325 = $l10 & 1;
if ($t325) { break 1; }
C2878::f2878(($l7 + 300) & 0xFFFFFFFF, $l11, 1099200, 4, $l6);
$t326 = $l7 + 308; if ($t326 < 0 || $t326 + 8 > $__astroCompiler_N) __oob($t326);
$t327 = $l12 + 8; $t328 = unpack('P', $__astroCompiler_M, $t326)[1]; if ($t327 < 0 || $t327 + 8 > $__astroCompiler_N) __oob($t327);
__st64($__astroCompiler_M, $t327, $t328);
$t329 = $l7 + 300; if ($t329 < 0 || $t329 + 8 > $__astroCompiler_N) __oob($t329);
$t330 = $l12; $t331 = unpack('P', $__astroCompiler_M, $t329)[1]; if ($t330 < 0 || $t330 + 8 > $__astroCompiler_N) __oob($t330);
__st64($__astroCompiler_M, $t330, $t331);
break 3;
} while (false);
C2877::f2877($l11, $l6);
break 2;
} while (false);
C11809::f11809(1106944);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t332 = $l12; if ($t332 < 0 || $t332 + 4 > $__astroCompiler_N) __oob($t332);
$t333 = unpack('V', $__astroCompiler_M, $t332)[1];
if ($t333) { break 2; }
C11809::f11809(1099204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t334 = $l12; if ($t334 < 0 || $t334 + 4 > $__astroCompiler_N) __oob($t334);
$t335 = unpack('V', $__astroCompiler_M, $t334)[1];
if ($t335) { break 1; }
C11809::f11809(1099184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1071::f1071(($l7 + 300) & 0xFFFFFFFF, $l12, $l6);
$l12 = 7;
$t336 = C1019::f1019($l6, ($l7 + 300) & 0xFFFFFFFF);
$l10 = $t336;
break 3;
} while (false);
$t337 = $l1 + 120; if ($t337 < 0 || $t337 + 1 > $__astroCompiler_N) __oob($t337);
$l13 = ord($__astroCompiler_M[$t337]);
C3082::f3082(($l7 + 300) & 0xFFFFFFFF, $l11, $l6);
$l10 = ($l13) ? 6 : (($l12) ? 4 : 3);
$l12 = ($l13) ? 1099236 : (($l12) ? 1099200 : 1099180);
} while (false);
C3083::f3083(($l7 + 16) & 0xFFFFFFFF, ($l7 + 300) & 0xFFFFFFFF, $l12, $l10, $l6);
$t338 = $l7 + 20; if ($t338 < 0 || $t338 + 4 > $__astroCompiler_N) __oob($t338);
$l10 = unpack('V', $__astroCompiler_M, $t338)[1];
$t339 = $l7 + 16; if ($t339 < 0 || $t339 + 1 > $__astroCompiler_N) __oob($t339);
$l12 = ord($__astroCompiler_M[$t339]);
} while (false);
$t340 = $l6 + 352; if ($t340 < 0 || $t340 + 4 > $__astroCompiler_N) __oob($t340);
$t341 = $l1 + 178; if ($t341 < 0 || $t341 + 1 > $__astroCompiler_N) __oob($t341);
C1104::f1104($l7, unpack('V', $__astroCompiler_M, $t340)[1], $l2, $l3, $l12, $l10, ($l7 + 272) & 0xFFFFFFFF, ord($__astroCompiler_M[$t341]));
$t342 = $l7; if ($t342 < 0 || $t342 + 1 > $__astroCompiler_N) __oob($t342);
$l10 = ord($__astroCompiler_M[$t342]);
$t343 = $l7 + 4; if ($t343 < 0 || $t343 + 4 > $__astroCompiler_N) __oob($t343);
$t344 = $l0 + 4; $t345 = unpack('V', $__astroCompiler_M, $t343)[1]; if ($t344 < 0 || $t344 + 4 > $__astroCompiler_N) __oob($t344);
$__astroCompiler_M[$t344] = chr($t345 & 255); $__astroCompiler_M[$t344 + 1] = chr(($t345 >> 8) & 255); $__astroCompiler_M[$t344 + 2] = chr(($t345 >> 16) & 255); $__astroCompiler_M[$t344 + 3] = chr(($t345 >> 24) & 255);
$t346 = $l0; $t347 = $l10; if ($t346 < 0 || $t346 + 1 > $__astroCompiler_N) __oob($t346);
$__astroCompiler_M[$t346] = chr($t347 & 255);
$__astroCompiler_G0 = ($l7 + 352) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
