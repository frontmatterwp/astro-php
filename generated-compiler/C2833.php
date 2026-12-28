<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2833 {
public static function f2833($l0, $l1, $l2) {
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
$l16 = 0;
$l17 = 0;
$l3 = ($__astroCompiler_G0 - 400) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 29);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 50);
if ($t4) { break 2; }
$l5 = ($l0 + 36) & 0xFFFFFFFF;
$t5 = $l4 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$l7 = ($l6 + 16) & 0xFFFFFFFF;
do {
$t6 = $l0 + 69; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ord($__astroCompiler_M[$t6]);
if ($t7) { break 1; }
C2834::f2834(($l3 + 360) & 0xFFFFFFFF, $l5, $l7);
$t8 = $l3 + 375; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l8 = ord($__astroCompiler_M[$t8]);
$t9 = $l3 + 373; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l7 = ord($__astroCompiler_M[$t9]);
$t10 = $l3 + 368; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l3 + 364; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l9 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 360; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l0 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l3 + 372; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l10 = ord($__astroCompiler_M[$t13]);
C1546::f1546(($l3 + 260) & 0xFFFFFFFF, $l6);
$t14 = C6182::f6182(($l6 + 8) & 0xFFFFFFFF);
$t15 = $l2 + 352; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C2616::f2616(($l3 + 248) & 0xFFFFFFFF, $t14, unpack('V', $__astroCompiler_M, $t15)[1]);
$t16 = $l3 + 252; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l11 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l3 + 276; $t18 = $l11; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 248; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l12 = ord($__astroCompiler_M[$t19]);
$t20 = $l3 + 272; $t21 = $l12; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
do {
do {
do {
do {
$t22 = ($l10 !== 1);
if ($t22) { break 1; }
$t23 = (($l7 & 1) === 0);
if ($t23) { break 2; }
} while (false);
do {
do {
$t24 = $l7 & 1;
if ($t24) { break 1; }
$t25 = $l3 + 280; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t27 = $l10;
if ($t27) { break 1; }
$t28 = C2820::f2820($l5);
$l5 = $t28;
break 2;
} while (false);
$t29 = C2821::f2821($l5, $l2);
$l5 = $t29;
} while (false);
$t30 = $l5 + 8; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$l17 = unpack('P', $__astroCompiler_M, $t30)[1];
$t31 = $l5; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l3 + 280; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l3 + 288; $t35 = $l17; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
} while (false);
do {
do {
$t36 = ($l0 === 0);
if ($t36) { break 1; }
$t37 = $l0; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l3 + 296; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l0 + 8; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 304; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
break 2;
} while (false);
$t43 = $l3 + 296; $t44 = 0; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
} while (false);
do {
do {
$t45 = ($l9 === 0);
if ($t45) { break 1; }
$t46 = $l9; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l3 + 312; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l9 + 8; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l3 + 320; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
break 2;
} while (false);
$t52 = $l3 + 312; $t53 = 0; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
} while (false);
$t54 = $l6 + 28; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l0 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l6 + 24; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l6 = unpack('V', $__astroCompiler_M, $t55)[1];
C2819::f2819(($l3 + 360) & 0xFFFFFFFF, $l12, $l11, 0, $l2);
$t56 = $l3 + 364; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l10 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l3 + 360; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$l9 = ord($__astroCompiler_M[$t57]);
$t58 = $l3 + 280; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l11 = (unpack('V', $__astroCompiler_M, $t58)[1]) ? (($l3 + 280) & 0xFFFFFFFF) : 0;
$t59 = $l3 + 296; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l3 + 368; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$t61 = $l3 + 372; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
C2800::f2800(($l3 + 80) & 0xFFFFFFFF, $l6, $l0, $l11, (unpack('V', $__astroCompiler_M, $t59)[1]) ? (($l3 + 296) & 0xFFFFFFFF) : 0, ord($__astroCompiler_M[$t60]), unpack('V', $__astroCompiler_M, $t61)[1], $l2);
$t62 = $l3 + 84; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l5 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l3 + 80; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$l7 = ord($__astroCompiler_M[$t63]);
$t64 = $l3 + 264; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l13 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l3 + 268; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l14 = unpack('V', $__astroCompiler_M, $t65)[1];
C2835::f2835(($l3 + 328) & 0xFFFFFFFF, $l13, $l14, $l2);
$t66 = C2657::f2657(($l3 + 328) & 0xFFFFFFFF, $l7, $l5, $l2);
$l12 = $t66;
$t67 = $l4 + 4; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l5 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l7 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l4; $t70 = 0; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l4 + 21; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$l8 = ord($__astroCompiler_M[$t71]);
C1077::f1077(($l3 + 72) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF, $l2);
$t72 = $l3 + 76; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l4 + 12; $t74 = unpack('V', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l4 + 8; $t76 = 0; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255);
$t77 = $l2 + 352; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
C2616::f2616(($l3 + 64) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t77)[1]);
$t78 = $l3 + 68; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l4 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l3 + 64; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$l15 = ord($__astroCompiler_M[$t79]);
$t80 = $l8;
if ($t80) { break 2; }
C2835::f2835(($l3 + 344) & 0xFFFFFFFF, $l13, $l14, $l2);
$t81 = C2657::f2657(($l3 + 344) & 0xFFFFFFFF, $l15, $l4, $l2);
$l8 = $t81;
$t82 = $l2 + 352; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l4 = unpack('V', $__astroCompiler_M, $t82)[1];
C1075::f1075(($l3 + 56) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF, $l2);
$t83 = $l3 + 376; $t84 = 7; if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255);
$t85 = $l3 + 372; $t86 = $l8; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3 + 368; $t88 = 12; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255);
$t89 = $l3 + 364; $t90 = $l12; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l3 + 360; $t92 = 12; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
$t93 = $l3 + 60; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = $l3 + 380; $t95 = unpack('V', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
C1142::f1142(($l3 + 384) & 0xFFFFFFFF, $l4, ($l3 + 360) & 0xFFFFFFFF);
C2755::f2755(($l3 + 48) & 0xFFFFFFFF, $l4, 0, 0, ($l3 + 384) & 0xFFFFFFFF);
$l4 = 25;
$t96 = $l3 + 312; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = $l3 + 52; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
C2805::f2805(($l3 + 40) & 0xFFFFFFFF, $l6, $l0, $l11, (unpack('V', $__astroCompiler_M, $t96)[1]) ? (($l3 + 312) & 0xFFFFFFFF) : 0, $l9, $l10, 25, unpack('V', $__astroCompiler_M, $t97)[1], $l7, $l5, $l2);
$t98 = $l2 + 352; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l6 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l3 + 40; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$l0 = ord($__astroCompiler_M[$t99]);
$t100 = $l3 + 44; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l10 = unpack('V', $__astroCompiler_M, $t100)[1];
C1075::f1075(($l3 + 32) & 0xFFFFFFFF, ($l3 + 344) & 0xFFFFFFFF, $l2);
$t101 = $l3 + 368; $t102 = 7; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255);
$t103 = $l3 + 364; $t104 = $l10; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l3 + 360; $t106 = $l0; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255);
$t107 = $l3 + 36; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = $l3 + 372; $t109 = unpack('V', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
C1141::f1141(($l3 + 384) & 0xFFFFFFFF, $l6, ($l3 + 360) & 0xFFFFFFFF);
C2755::f2755(($l3 + 24) & 0xFFFFFFFF, $l6, $l7, $l5, ($l3 + 384) & 0xFFFFFFFF);
$t110 = $l3 + 28; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l2 = unpack('V', $__astroCompiler_M, $t110)[1];
break 3;
} while (false);
$t111 = ($l0 === 0);
if ($t111) { break 6; }
C1075::f1075(($l3 + 240) & 0xFFFFFFFF, $l0, $l2);
$t112 = $l3 + 244; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l7 = unpack('V', $__astroCompiler_M, $t112)[1];
C1075::f1075(($l3 + 232) & 0xFFFFFFFF, $l0, $l2);
$l15 = 0;
$t113 = $l3 + 236; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l0 = unpack('V', $__astroCompiler_M, $t113)[1];
$t114 = $l5 + 12; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = $l5; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
C2808::f2808(($l3 + 224) & 0xFFFFFFFF, $l8 & 1, (unpack('V', $__astroCompiler_M, $t115)[1]) ? (unpack('V', $__astroCompiler_M, $t114)[1]) : 0, ($l3 + 272) & 0xFFFFFFFF, $l2);
do {
do {
$t116 = $l3 + 224; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l6 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = ($l6 === 0);
if ($t117) { break 1; }
$t118 = $l3 + 228; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
C5757::f5757(($l2 + 224) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t118)[1]);
C2813::f2813(($l3 + 216) & 0xFFFFFFFF, 7, $l7, 0, 0, $l2);
$l16 = 255;
$t119 = $l3 + 220; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l5 = unpack('V', $__astroCompiler_M, $t119)[1];
$t120 = $l3 + 216; if ($t120 < 0 || $t120 + 1 > $__astroCompiler_N) __oob($t120);
$l7 = ord($__astroCompiler_M[$t120]);
break 2;
} while (false);
$t121 = C2821::f2821($l5, $l2);
$l5 = $t121;
C1075::f1075(($l3 + 208) & 0xFFFFFFFF, $l5, $l2);
$t122 = $l3 + 212; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l10 = unpack('V', $__astroCompiler_M, $t122)[1];
C1075::f1075(($l3 + 200) & 0xFFFFFFFF, $l5, $l2);
$t123 = $l3 + 204; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l15 = unpack('V', $__astroCompiler_M, $t123)[1];
C2819::f2819(($l3 + 360) & 0xFFFFFFFF, $l12, $l11, 0, $l2);
$t124 = $l3 + 364; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l11 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = $l3 + 360; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$l12 = ord($__astroCompiler_M[$t125]);
$t126 = $l3 + 368; if ($t126 < 0 || $t126 + 1 > $__astroCompiler_N) __oob($t126);
$t127 = $l3 + 372; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
C2822::f2822(($l3 + 192) & 0xFFFFFFFF, $l10, ord($__astroCompiler_M[$t126]), unpack('V', $__astroCompiler_M, $t127)[1], $l7, 0, 0, $l2);
$l16 = 7;
$t128 = $l3 + 196; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$l5 = unpack('V', $__astroCompiler_M, $t128)[1];
$t129 = $l3 + 192; if ($t129 < 0 || $t129 + 1 > $__astroCompiler_N) __oob($t129);
$l7 = ord($__astroCompiler_M[$t129]);
} while (false);
$t130 = $l3 + 264; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l13 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = $l3 + 268; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l14 = unpack('V', $__astroCompiler_M, $t131)[1];
C2835::f2835(($l3 + 328) & 0xFFFFFFFF, $l13, $l14, $l2);
$t132 = C2657::f2657(($l3 + 328) & 0xFFFFFFFF, $l7, $l5, $l2);
$l5 = $t132;
$t133 = $l4 + 4; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l7 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = $l4; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l10 = unpack('V', $__astroCompiler_M, $t134)[1];
$t135 = $l4; $t136 = 0; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l4 + 21; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$l9 = ord($__astroCompiler_M[$t137]);
C1077::f1077(($l3 + 184) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF, $l2);
$t138 = $l3 + 188; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$t139 = $l4 + 12; $t140 = unpack('V', $__astroCompiler_M, $t138)[1]; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l4 + 8; $t142 = 0; if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255);
$t143 = $l2 + 352; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
C2616::f2616(($l3 + 176) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t143)[1]);
$t144 = $l3 + 180; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l4 = unpack('V', $__astroCompiler_M, $t144)[1];
$t145 = $l3 + 176; if ($t145 < 0 || $t145 + 1 > $__astroCompiler_N) __oob($t145);
$l8 = ord($__astroCompiler_M[$t145]);
do {
do {
do {
$t146 = $l9;
if ($t146) { break 1; }
C2835::f2835(($l3 + 344) & 0xFFFFFFFF, $l13, $l14, $l2);
$t147 = C2657::f2657(($l3 + 344) & 0xFFFFFFFF, $l8, $l4, $l2);
$l9 = $t147;
$t148 = $l2 + 352; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l4 = unpack('V', $__astroCompiler_M, $t148)[1];
C1075::f1075(($l3 + 168) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF, $l2);
$t149 = $l3 + 376; $t150 = 7; if ($t149 < 0 || $t149 + 1 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255);
$t151 = $l3 + 372; $t152 = $l9; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l3 + 368; $t154 = 12; if ($t153 < 0 || $t153 + 1 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255);
$t155 = $l3 + 364; $t156 = $l5; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l3 + 360; $t158 = 12; if ($t157 < 0 || $t157 + 1 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255);
$t159 = $l3 + 172; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$t160 = $l3 + 380; $t161 = unpack('V', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255); $__astroCompiler_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroCompiler_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroCompiler_M[$t160 + 3] = chr(($t161 >> 24) & 255);
C1142::f1142(($l3 + 384) & 0xFFFFFFFF, $l4, ($l3 + 360) & 0xFFFFFFFF);
C2755::f2755(($l3 + 160) & 0xFFFFFFFF, $l4, 0, 0, ($l3 + 384) & 0xFFFFFFFF);
$t162 = $l3 + 164; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$l4 = unpack('V', $__astroCompiler_M, $t162)[1];
$t163 = ($l6 === 0);
if ($t163) { break 2; }
$l6 = 25;
break 3;
} while (false);
$t164 = $l2 + 352; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$l9 = unpack('V', $__astroCompiler_M, $t164)[1];
$t165 = $l3 + 372; $t166 = $l4; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l3 + 368; $t168 = $l8; if ($t167 < 0 || $t167 + 1 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255);
$t169 = $l3 + 364; $t170 = $l5; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l3 + 360; $t172 = 12; if ($t171 < 0 || $t171 + 1 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255);
C1141::f1141(($l3 + 384) & 0xFFFFFFFF, $l9, ($l3 + 360) & 0xFFFFFFFF);
C2755::f2755(($l3 + 112) & 0xFFFFFFFF, $l9, 0, 0, ($l3 + 384) & 0xFFFFFFFF);
$t173 = $l3 + 116; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$l4 = unpack('V', $__astroCompiler_M, $t173)[1];
$l5 = 25;
do {
$t174 = $l6;
if ($t174) { break 1; }
C2810::f2810(($l3 + 104) & 0xFFFFFFFF, $l16, $l15, $l12, $l11, 25, $l4, 0, 0, $l2);
$l5 = 15;
$t175 = $l3 + 108; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$l4 = unpack('V', $__astroCompiler_M, $t175)[1];
} while (false);
$t176 = $l2 + 352; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l6 = unpack('V', $__astroCompiler_M, $t176)[1];
C2836::f2836(($l3 + 96) & 0xFFFFFFFF, $l0, 0, 0, $l2);
$t177 = $l3 + 96; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$t178 = $l3 + 100; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
C1394::f1394(($l3 + 88) & 0xFFFFFFFF, $l6, $l10, $l7, ord($__astroCompiler_M[$t177]), unpack('V', $__astroCompiler_M, $t178)[1], $l5, $l4);
$t179 = $l3 + 92; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$t180 = $l1 + 4; $t181 = unpack('V', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l1; $t183 = 12; if ($t182 < 0 || $t182 + 1 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255);
break 9;
} while (false);
C2810::f2810(($l3 + 152) & 0xFFFFFFFF, $l16, $l15, $l12, $l11, 25, $l4, 0, 0, $l2);
$l6 = 15;
$t184 = $l3 + 156; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$l4 = unpack('V', $__astroCompiler_M, $t184)[1];
} while (false);
$t185 = $l2 + 352; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$l5 = unpack('V', $__astroCompiler_M, $t185)[1];
C2836::f2836(($l3 + 144) & 0xFFFFFFFF, $l0, 0, 0, $l2);
$t186 = $l3 + 144; if ($t186 < 0 || $t186 + 1 > $__astroCompiler_N) __oob($t186);
$t187 = $l3 + 148; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
C1394::f1394(($l3 + 136) & 0xFFFFFFFF, $l5, 0, 0, ord($__astroCompiler_M[$t186]), unpack('V', $__astroCompiler_M, $t187)[1], $l6, $l4);
$t188 = $l2 + 352; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$l4 = unpack('V', $__astroCompiler_M, $t188)[1];
$t189 = $l3 + 140; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$l6 = unpack('V', $__astroCompiler_M, $t189)[1];
C1075::f1075(($l3 + 128) & 0xFFFFFFFF, ($l3 + 344) & 0xFFFFFFFF, $l2);
$t190 = $l3 + 368; $t191 = 7; if ($t190 < 0 || $t190 + 1 > $__astroCompiler_N) __oob($t190);
$__astroCompiler_M[$t190] = chr($t191 & 255);
$t192 = $l3 + 364; $t193 = $l6; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l3 + 360; $t195 = 12; if ($t194 < 0 || $t194 + 1 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255);
$t196 = $l3 + 132; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$t197 = $l3 + 372; $t198 = unpack('V', $__astroCompiler_M, $t196)[1]; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255); $__astroCompiler_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroCompiler_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroCompiler_M[$t197 + 3] = chr(($t198 >> 24) & 255);
C1141::f1141(($l3 + 384) & 0xFFFFFFFF, $l4, ($l3 + 360) & 0xFFFFFFFF);
C2755::f2755(($l3 + 120) & 0xFFFFFFFF, $l4, $l10, $l7, ($l3 + 384) & 0xFFFFFFFF);
$t199 = $l3 + 124; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$t200 = $l1 + 4; $t201 = unpack('V', $__astroCompiler_M, $t199)[1]; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255); $__astroCompiler_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroCompiler_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroCompiler_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l1; $t203 = 25; if ($t202 < 0 || $t202 + 1 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255);
break 7;
} while (false);
$t204 = $l2 + 352; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$l8 = unpack('V', $__astroCompiler_M, $t204)[1];
$t205 = $l3 + 372; $t206 = $l4; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l3 + 368; $t208 = $l15; if ($t207 < 0 || $t207 + 1 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255);
$t209 = $l3 + 364; $t210 = $l12; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$__astroCompiler_M[$t209] = chr($t210 & 255); $__astroCompiler_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroCompiler_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroCompiler_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$t211 = $l3 + 360; $t212 = 12; if ($t211 < 0 || $t211 + 1 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255);
C1141::f1141(($l3 + 384) & 0xFFFFFFFF, $l8, ($l3 + 360) & 0xFFFFFFFF);
C2755::f2755(($l3 + 16) & 0xFFFFFFFF, $l8, 0, 0, ($l3 + 384) & 0xFFFFFFFF);
$t213 = $l3 + 312; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$t214 = $l3 + 20; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
C2805::f2805(($l3 + 8) & 0xFFFFFFFF, $l6, $l0, $l11, (unpack('V', $__astroCompiler_M, $t213)[1]) ? (($l3 + 312) & 0xFFFFFFFF) : 0, $l9, $l10, 25, unpack('V', $__astroCompiler_M, $t214)[1], $l7, $l5, $l2);
$t215 = $l3 + 12; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$l2 = unpack('V', $__astroCompiler_M, $t215)[1];
$t216 = $l3 + 8; if ($t216 < 0 || $t216 + 1 > $__astroCompiler_N) __oob($t216);
$l4 = ord($__astroCompiler_M[$t216]);
} while (false);
$t217 = $l1; $t218 = $l4; if ($t217 < 0 || $t217 + 1 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255);
$t219 = $l1 + 4; $t220 = $l2; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255); $__astroCompiler_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroCompiler_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroCompiler_M[$t219 + 3] = chr(($t220 >> 24) & 255);
break 5;
} while (false);
C2817::f2817(($l3 + 360) & 0xFFFFFFFF, $l5, $l7);
$t221 = $l3 + 360; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$l1 = unpack('V', $__astroCompiler_M, $t221)[1];
$t222 = $l2 + 352; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
C2616::f2616($l3, ($l6 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t222)[1]);
$t223 = $l3; if ($t223 < 0 || $t223 + 1 > $__astroCompiler_N) __oob($t223);
$t224 = $l3 + 4; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$t225 = $l6; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$t226 = $l6 + 4; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$t227 = C2818::f2818(ord($__astroCompiler_M[$t223]), unpack('V', $__astroCompiler_M, $t224)[1], $l1, unpack('V', $__astroCompiler_M, $t225)[1], unpack('V', $__astroCompiler_M, $t226)[1], $l2);
$t228 = $l4 + 12; $t229 = $t227; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$__astroCompiler_M[$t228] = chr($t229 & 255); $__astroCompiler_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroCompiler_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroCompiler_M[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l4 + 8; $t231 = 48; if ($t230 < 0 || $t230 + 1 > $__astroCompiler_N) __oob($t230);
$__astroCompiler_M[$t230] = chr($t231 & 255);
break 5;
} while (false);
C11753::f11753(1094512, 40, 1098492);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1098476);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1098460);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C20::f20(($l3 + 260) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 400) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
