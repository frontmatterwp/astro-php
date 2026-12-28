<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2831 {
public static function f2831($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l5 = ($__astroCompiler_G0 - 224) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 352; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C2616::f2616(($l5 + 176) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1]);
$t3 = $l5 + 180; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 188; $t5 = $l8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l5 + 176; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l9 = ord($__astroCompiler_M[$t6]);
$t7 = $l5 + 184; $t8 = $l9; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$l10 = ($l2 + 16) & 0xFFFFFFFF;
$l11 = ($l1 + 36) & 0xFFFFFFFF;
do {
do {
do {
$t9 = $l3;
if ($t9) { break 1; }
C2643::f2643(($l5 + 208) & 0xFFFFFFFF, $l11, $l10);
$t10 = $l5 + 219; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l10 = ord($__astroCompiler_M[$t10]);
$t11 = ($l10 !== 2);
if ($t11) { break 2; }
$t12 = $l2 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l2 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C2804::f2804(($l5 + 168) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1], $l9, $l8, $l7, $l6, $l4);
$t14 = $l5 + 172; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l2 = unpack('V', $__astroCompiler_M, $t14)[1];
$l1 = 25;
break 3;
} while (false);
C2644::f2644(($l5 + 208) & 0xFFFFFFFF, $l11, $l10);
$t15 = $l5 + 219; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l10 = ord($__astroCompiler_M[$t15]);
$t16 = ($l10 !== 2);
if ($t16) { break 1; }
$t17 = $l2 + 24; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 28; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C2807::f2807(($l5 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1], $l9, $l8, 255, 0, $l7, $l6, $l4);
$t19 = $l5 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l2 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l5 + 8; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l1 = ord($__astroCompiler_M[$t20]);
break 2;
} while (false);
$t21 = $l5 + 218; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l12 = ord($__astroCompiler_M[$t21]);
$t22 = $l5 + 217; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l13 = ord($__astroCompiler_M[$t22]);
$t23 = $l5 + 216; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l14 = ord($__astroCompiler_M[$t23]);
$t24 = $l5 + 212; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l11 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l5 + 208; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l2 = unpack('V', $__astroCompiler_M, $t25)[1];
do {
do {
do {
do {
do {
do {
do {
do {
$t26 = $l1 + 69; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ord($__astroCompiler_M[$t26]);
if ($t27) { break 1; }
C1075::f1075(($l5 + 160) & 0xFFFFFFFF, $l2, $l4);
$t28 = $l5 + 164; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l2 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l14 & 1;
if ($t29) { break 4; }
$t30 = $l13 & 1;
if ($t30) { break 3; }
$t31 = $l3;
if ($t31) { break 2; }
C2803::f2803(($l5 + 152) & 0xFFFFFFFF, $l2, $l9, $l8, $l7, $l6, $l4);
$l1 = 15;
$t32 = $l5 + 156; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l2 = unpack('V', $__astroCompiler_M, $t32)[1];
break 9;
} while (false);
$l1 = 48;
$t33 = C2818::f2818($l9, $l8, $l2, $l7, $l6, $l4);
$l2 = $t33;
break 8;
} while (false);
$t34 = $l4 + 352; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l3 = unpack('V', $__astroCompiler_M, $t34)[1];
C1409::f1409(($l5 + 208) & 0xFFFFFFFF, $l9, $l8);
do {
do {
$t35 = $l3 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l10 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l10 + 16; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l1 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l1 < 32);
if ($t37) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t38 = $l10; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = ($l1 < (unpack('V', $__astroCompiler_M, $t38)[1]));
if ($t39) { break 1; }
$t40 = $l10 + 16; $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 2;
} while (false);
$t42 = C7214::f7214($l3, 4, 32);
$l1 = $t42;
$t43 = ($l1 === 0);
if ($t43) { break 4; }
} while (false);
$t44 = $l1 + 4; $t45 = $l2; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1; $t47 = 7; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$t48 = $l5 + 208; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l1 + 16; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l5 + 216; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l1 + 24; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l5 + 204; $t55 = $l3; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l5 + 196; $t57 = 8589934594; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l5 + 192; $t59 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
C1184::f1184(($l5 + 144) & 0xFFFFFFFF, $l3, 0, 0, ($l5 + 192) & 0xFFFFFFFF);
$t60 = $l5 + 148; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l2 = unpack('V', $__astroCompiler_M, $t60)[1];
C2843::f2843(($l5 + 136) & 0xFFFFFFFF, 14, $l4);
$t61 = $l5 + 220; $t62 = $l2; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l5 + 216; $t64 = 10; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255);
$t65 = $l5 + 140; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l5 + 212; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l5 + 136; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$t69 = $l5 + 208; $t70 = ord($__astroCompiler_M[$t68]); if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
C1141::f1141(($l5 + 192) & 0xFFFFFFFF, $l3, ($l5 + 208) & 0xFFFFFFFF);
C1414::f1414(($l5 + 128) & 0xFFFFFFFF, 16, $l7, $l6, ($l5 + 192) & 0xFFFFFFFF, $l4);
$t71 = $l5 + 132; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
C2813::f2813(($l5 + 120) & 0xFFFFFFFF, 15, unpack('V', $__astroCompiler_M, $t71)[1], $l7, $l6, $l4);
$t72 = $l5 + 124; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l2 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l5 + 120; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$l1 = ord($__astroCompiler_M[$t73]);
break 7;
} while (false);
$t74 = C2820::f2820($l11);
C1075::f1075(($l5 + 112) & 0xFFFFFFFF, $t74, $l4);
$t75 = $l5 + 116; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l10 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = $l3;
if ($t76) { break 3; }
do {
$t77 = $l12 & 1;
if ($t77) { break 1; }
C2810::f2810(($l5 + 104) & 0xFFFFFFFF, 7, $l10, $l9, $l8, 7, $l2, $l7, $l6, $l4);
$l1 = 15;
$t78 = $l5 + 108; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l2 = unpack('V', $__astroCompiler_M, $t78)[1];
break 7;
} while (false);
$l1 = 15;
$t79 = C2801::f2801($l10, $l9, $l8, $l4);
C2802::f2802(($l5 + 96) & 0xFFFFFFFF, $l2, 15, $t79, $l7, $l6, $l4);
$t80 = $l5 + 100; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l2 = unpack('V', $__astroCompiler_M, $t80)[1];
break 6;
} while (false);
$t81 = $l11 + 12; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l11; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
C2808::f2808(($l5 + 80) & 0xFFFFFFFF, $l10 & 1, (unpack('V', $__astroCompiler_M, $t82)[1]) ? (unpack('V', $__astroCompiler_M, $t81)[1]) : 0, ($l5 + 184) & 0xFFFFFFFF, $l4);
do {
$t83 = $l5 + 80; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l1 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = ($l1 === 0);
if ($t84) { break 1; }
$t85 = $l5 + 84; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l10 = unpack('V', $__astroCompiler_M, $t85)[1];
do {
$t86 = $l13 & 1;
if ($t86) { break 1; }
C5757::f5757(($l4 + 224) & 0xFFFFFFFF, $l1, $l10);
C2813::f2813(($l5 + 72) & 0xFFFFFFFF, 7, $l2, $l7, $l6, $l4);
$t87 = $l5 + 76; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l2 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l5 + 72; if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$l1 = ord($__astroCompiler_M[$t88]);
break 7;
} while (false);
$t89 = $l3;
if ($t89) { break 4; }
do {
$t90 = $l12 & 1;
if ($t90) { break 1; }
C5757::f5757(($l4 + 224) & 0xFFFFFFFF, $l1, $l10);
$l1 = 7;
break 7;
} while (false);
C2802::f2802(($l5 + 64) & 0xFFFFFFFF, $l2, $l9, $l8, $l7, $l6, $l4);
$l1 = 15;
$t91 = $l5 + 68; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l2 = unpack('V', $__astroCompiler_M, $t91)[1];
break 6;
} while (false);
$t92 = C2821::f2821($l11, $l4);
C1075::f1075(($l5 + 48) & 0xFFFFFFFF, $t92, $l4);
$t93 = $l5 + 52; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l10 = unpack('V', $__astroCompiler_M, $t93)[1];
do {
$t94 = $l13 & 1;
if ($t94) { break 1; }
C2822::f2822(($l5 + 40) & 0xFFFFFFFF, $l10, $l9, $l8, $l2, $l7, $l6, $l4);
$t95 = $l5 + 44; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l2 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = $l5 + 40; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$l1 = ord($__astroCompiler_M[$t96]);
break 6;
} while (false);
$t97 = $l3;
if ($t97) { break 4; }
do {
$t98 = $l12 & 1;
if ($t98) { break 1; }
C2810::f2810(($l5 + 32) & 0xFFFFFFFF, 7, $l10, $l9, $l8, 7, $l2, $l7, $l6, $l4);
$l1 = 15;
$t99 = $l5 + 36; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l2 = unpack('V', $__astroCompiler_M, $t99)[1];
break 6;
} while (false);
$l1 = 15;
$t100 = C2801::f2801($l10, $l9, $l8, $l4);
C2802::f2802(($l5 + 24) & 0xFFFFFFFF, $l2, 15, $t100, $l7, $l6, $l4);
$t101 = $l5 + 28; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l2 = unpack('V', $__astroCompiler_M, $t101)[1];
break 5;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t102 = C2801::f2801($l10, $l9, $l8, $l4);
C2812::f2812(($l5 + 88) & 0xFFFFFFFF, $l2, 15, $t102, $l7, $l6, $l4);
$t103 = $l5 + 92; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l2 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = $l5 + 88; if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$l1 = ord($__astroCompiler_M[$t104]);
break 3;
} while (false);
C2812::f2812(($l5 + 56) & 0xFFFFFFFF, $l2, $l9, $l8, $l7, $l6, $l4);
$t105 = $l5 + 60; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l2 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l5 + 56; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$l1 = ord($__astroCompiler_M[$t106]);
break 2;
} while (false);
$t107 = C2801::f2801($l10, $l9, $l8, $l4);
C2812::f2812(($l5 + 16) & 0xFFFFFFFF, $l2, 15, $t107, $l7, $l6, $l4);
$t108 = $l5 + 20; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l2 = unpack('V', $__astroCompiler_M, $t108)[1];
$t109 = $l5 + 16; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$l1 = ord($__astroCompiler_M[$t109]);
} while (false);
$t110 = $l0 + 4; $t111 = $l2; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0; $t113 = $l1; if ($t112 < 0 || $t112 + 1 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255);
$__astroCompiler_G0 = ($l5 + 224) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
