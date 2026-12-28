<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3307 {
public static function f3307($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967284) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 6; } elseif ($t1 === 2) { break 1; } else { break 6; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 28; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 13);
if ($t4) { break 2; }
break 5;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 28; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 6);
if ($t7) { break 4; }
$t8 = $l4 + 16; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 3);
if ($t9) { break 4; }
do {
do {
do {
do {
$t10 = $l4 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l5 = ord($__astroCompiler_M[$t10]);
$t11 = ($l5 + 4294967248) & 0xFFFFFFFF;
if ($t11 === 0) { break 2; } elseif ($t11 === 1) { break 3; } elseif ($t11 === 2) { break 4; } else { break 1; }
} while (false);
$t12 = $l5;
if ($t12) { break 7; }
$t13 = $l3 + 152; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 144; $t16 = 4; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l2 + 352; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l3 + 156; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l6 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l7 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l4 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = C1091::f1091($l5);
$t24 = C2845::f2845(($l2 + 224) & 0xFFFFFFFF, $t23);
$l8 = $t24;
$t25 = $l8 + 12; $t26 = 2; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
do {
do {
$t27 = $l8 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l8 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l8 === 0);
if ($t28) { break 1; }
$t29 = $l5 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l3 + 136; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l5; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 128; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
C2719::f2719(($l3 + 16) & 0xFFFFFFFF, $l2, 0, 0, ($l3 + 128) & 0xFFFFFFFF, $l8, 1);
$t35 = $l3 + 20; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l5 = unpack('V', $__astroCompiler_M, $t35)[1];
break 2;
} while (false);
$t36 = $l5 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l3 + 136; $t38 = unpack('V', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l5; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l3 + 128; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
C2720::f2720(($l3 + 8) & 0xFFFFFFFF, $l2, 0, 0, ($l3 + 128) & 0xFFFFFFFF, 1);
$t42 = $l3 + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
C2900::f2900(($l3 + 128) & 0xFFFFFFFF, 7, unpack('V', $__astroCompiler_M, $t42)[1], ($l3 + 144) & 0xFFFFFFFF, $l2);
C1075::f1075($l3, ($l3 + 128) & 0xFFFFFFFF, $l2);
$t43 = $l3 + 4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l5 = unpack('V', $__astroCompiler_M, $t43)[1];
} while (false);
C2902::f2902($l4, 7, $l5, $l2);
C2901::f2901($l1, ($l3 + 144) & 0xFFFFFFFF, $l7, $l6, $l2);
break 7;
} while (false);
$t44 = $l3 + 152; $t45 = 0; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 144; $t47 = 4; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l2 + 352; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l3 + 156; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l4 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l6 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l7 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l4 + 12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l5 = unpack('V', $__astroCompiler_M, $t53)[1];
C2904::f2904(($l3 + 64) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, $l2);
$l8 = ($l5 + 16) & 0xFFFFFFFF;
$t54 = $l2 + 352; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l9 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l3 + 68; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l10 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 64; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$l11 = ord($__astroCompiler_M[$t56]);
do {
do {
$t57 = $l5 + 16; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$t58 = ((ord($__astroCompiler_M[$t57])) < 6);
if ($t58) { break 1; }
C2616::f2616(($l3 + 56) & 0xFFFFFFFF, $l8, $l9);
$t59 = $l3 + 56; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$t60 = $l3 + 60; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
C2900::f2900(($l3 + 128) & 0xFFFFFFFF, ord($__astroCompiler_M[$t59]), unpack('V', $__astroCompiler_M, $t60)[1], ($l3 + 144) & 0xFFFFFFFF, $l2);
C1075::f1075(($l3 + 48) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, $l2);
$t61 = $l3 + 52; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l5 + 20; $t63 = unpack('V', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$l8 = 7;
$t64 = $l5 + 16; $t65 = 7; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
C1075::f1075(($l3 + 40) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, $l2);
$t66 = $l3 + 44; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l5 = unpack('V', $__astroCompiler_M, $t66)[1];
break 2;
} while (false);
C6234::f6234(($l3 + 32) & 0xFFFFFFFF, $l8, $l9);
$t67 = $l3 + 36; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l5 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l3 + 32; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$l8 = ord($__astroCompiler_M[$t68]);
} while (false);
$t69 = $l2 + 352; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
C1391::f1391(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t69)[1], 0, 0, $l11, $l10, $l8, $l5);
$t70 = $l3 + 28; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
C2902::f2902($l4, 48, unpack('V', $__astroCompiler_M, $t70)[1], $l2);
C2901::f2901($l1, ($l3 + 144) & 0xFFFFFFFF, $l7, $l6, $l2);
break 6;
} while (false);
$t71 = $l3 + 152; $t72 = 0; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l3 + 144; $t74 = 4; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l2 + 352; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l3 + 156; $t77 = unpack('V', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l4; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l8 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l4 + 4; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l9 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l4 + 12; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l5 = unpack('V', $__astroCompiler_M, $t80)[1];
$l10 = ($l5 + 8) & 0xFFFFFFFF;
C2904::f2904(($l3 + 104) & 0xFFFFFFFF, $l10, ($l3 + 144) & 0xFFFFFFFF, $l2);
$t81 = $l5 + 16; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l6 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l5 + 20; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l7 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l3 + 108; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l11 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l3 + 104; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$l12 = ord($__astroCompiler_M[$t84]);
$t85 = $l5 + 32; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l3 + 136; $t87 = unpack('V', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l5 + 24; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l3 + 128; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l2 + 352; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
C1106::f1106(($l3 + 96) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t91)[1], $l6, $l7, ($l5 + 24) & 0xFFFFFFFF);
$t92 = $l2 + 352; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = $l3 + 100; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
C1391::f1391(($l3 + 88) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t92)[1], 0, 0, $l12, $l11, 5, unpack('V', $__astroCompiler_M, $t93)[1]);
$t94 = $l5; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l11 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = $l5 + 4; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l5 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = $l3 + 92; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l12 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l2 + 352; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l13 = unpack('V', $__astroCompiler_M, $t97)[1];
C2616::f2616(($l3 + 80) & 0xFFFFFFFF, $l10, $l13);
$t98 = $l3 + 84; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l10 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l3 + 80; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$l14 = ord($__astroCompiler_M[$t99]);
$t100 = $l2 + 352; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
C1106::f1106(($l3 + 72) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t100)[1], $l6, $l7, ($l3 + 128) & 0xFFFFFFFF);
$t101 = $l3 + 76; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = C2786::f2786($l13, $l11, $l5, $l14, $l10, 5, unpack('V', $__astroCompiler_M, $t101)[1]);
$t103 = $l4 + 12; $t104 = $t102; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l4 + 8; $t106 = 48; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255);
C2902::f2902($l4, 48, $l12, $l2);
C2901::f2901($l1, ($l3 + 144) & 0xFFFFFFFF, $l8, $l9, $l2);
break 5;
} while (false);
$t107 = $l4 + 4; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l8 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = $l4; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l9 = unpack('V', $__astroCompiler_M, $t108)[1];
$t109 = $l4 + 12; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l6 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = $l3 + 152; $t111 = 0; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l3 + 144; $t113 = 4; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l2 + 352; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = $l3 + 156; $t116 = unpack('V', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
C2904::f2904(($l3 + 112) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, $l2);
$t117 = $l6 + 36; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l10 = unpack('V', $__astroCompiler_M, $t117)[1];
$t118 = $l6 + 20; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l11 = unpack('V', $__astroCompiler_M, $t118)[1];
$t119 = $l6 + 16; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l12 = unpack('V', $__astroCompiler_M, $t119)[1];
$t120 = $l3 + 116; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l13 = unpack('V', $__astroCompiler_M, $t120)[1];
$t121 = $l3 + 112; if ($t121 < 0 || $t121 + 1 > $__astroCompiler_N) __oob($t121);
$l14 = ord($__astroCompiler_M[$t121]);
do {
do {
$t122 = $l2 + 352; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l15 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = $l15 + 8; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l7 = unpack('V', $__astroCompiler_M, $t123)[1];
$t124 = $l7 + 16; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l5 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = ($l5 < 48);
if ($t125) { break 1; }
$l5 = (($l5 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t126 = $l7; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$t127 = ($l5 < (unpack('V', $__astroCompiler_M, $t126)[1]));
if ($t127) { break 1; }
$t128 = $l7 + 16; $t129 = $l5; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
break 2;
} while (false);
$t130 = C7214::f7214($l15, 4, 48);
$l5 = $t130;
$t131 = ($l5 === 0);
if ($t131) { break 3; }
} while (false);
$t132 = $l5 + 20; $t133 = $l11; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l5 + 16; $t135 = $l12; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l5 + 8; $t137 = $l14; if ($t136 < 0 || $t136 + 1 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255);
$t138 = $l5; $t139 = 0; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$t140 = $l5 + 12; $t141 = $l13; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l6 + 24; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
$t143 = $l5 + 24; $t144 = unpack('P', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l6 + 32; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$t146 = $l5 + 32; $t147 = unpack('V', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l5 + 44; $t149 = 0; if ($t148 < 0 || $t148 + 1 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255);
$t150 = $l5 + 40; $t151 = 4294967295; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l5 + 36; $t153 = $l10; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l3 + 152; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l3 + 136; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
$t157 = $l3 + 144; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
$t158 = $l3 + 128; $t159 = unpack('P', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
C2902::f2902($l4, 50, $l5, $l2);
C2901::f2901($l1, ($l3 + 128) & 0xFFFFFFFF, $l9, $l8, $l2);
break 4;
} while (false);
$t160 = $l4 + 8; if ($t160 < 0 || $t160 + 1 > $__astroCompiler_N) __oob($t160);
$t161 = ((ord($__astroCompiler_M[$t160])) === 3);
if ($t161) { break 3; }
$t162 = $l4 + 16; if ($t162 < 0 || $t162 + 1 > $__astroCompiler_N) __oob($t162);
$t163 = ((ord($__astroCompiler_M[$t162])) === 3);
if ($t163) { break 3; }
$t164 = $l2 + 352; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
C2616::f2616(($l3 + 120) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t164)[1]);
$t165 = $l3 + 120; if ($t165 < 0 || $t165 + 1 > $__astroCompiler_N) __oob($t165);
$t166 = ((ord($__astroCompiler_M[$t165])) !== 14);
if ($t166) { break 2; }
$t167 = $l3 + 124; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l4 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = $l4; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$t169 = $l4 + 4; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$t170 = $l4 + 8; if ($t170 < 0 || $t170 + 1 > $__astroCompiler_N) __oob($t170);
$t171 = $l4 + 12; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$t172 = $l4 + 16; if ($t172 < 0 || $t172 + 1 > $__astroCompiler_N) __oob($t172);
$t173 = $l4 + 20; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$t174 = C2903::f2903(unpack('V', $__astroCompiler_M, $t168)[1], unpack('V', $__astroCompiler_M, $t169)[1], ord($__astroCompiler_M[$t170]), unpack('V', $__astroCompiler_M, $t171)[1], ord($__astroCompiler_M[$t172]), unpack('V', $__astroCompiler_M, $t173)[1], $l2);
$t175 = $l1 + 4; $t176 = $t174; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l1; $t178 = 15; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255);
break 3;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1099568);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
