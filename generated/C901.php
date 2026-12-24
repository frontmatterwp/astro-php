<?php
namespace AstroPHP\Internal\Generated;
final class C901 {
public static function f901($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l18 = 0;
$l5 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
C558::f558(($l5 + 52) & 0xFFFFFFFF, $l1, 0, 0);
do {
do {
$t0 = $l1 + 552; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
$t2 = $l5 + 68; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$t3 = ((((ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8))) & 61439) === 0);
if ($t3) { break 2; }
C397::f397($l1, ($l5 + 52) & 0xFFFFFFFF, 0, 1);
break 2;
} while (false);
$t4 = $l5 + 68; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$l6 = ($l2 & 255) ? 0 : 174;
$t5 = (((((ord($__astroPHP_M[$t4]) | (ord($__astroPHP_M[$t4 + 1]) << 8))) & ($l6 ^ 4294967295)) & 61439) === 0);
if ($t5) { break 1; }
C399::f399($l1, ($l5 + 52) & 0xFFFFFFFF, $l6, 1);
} while (false);
C204::f204(($l5 + 40) & 0xFFFFFFFF, $l1);
$t6 = $l5 + 44; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 76; $t8 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 40; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l8 = ord($__astroPHP_M[$t9]);
$t10 = $l5 + 72; $t11 = $l8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
do {
do {
do {
$t12 = $l1 + 552; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ord($__astroPHP_M[$t12]);
if ($t13) { break 1; }
$t14 = C602::f602($l1);
$l9 = $t14;
$l6 = 0;
do {
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = (((((unpack('P', $__astroPHP_M, $t15)[1]) & 0xFFFFFFFF)) & 255) === 103);
if ($t16) { break 1; }
$l6 = $l6;
$l10 = 255;
$l9 = $l9;
$l11 = 0;
break 4;
} while (false);
$t17 = $l1 + 288; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 548; $t19 = __shru64((unpack('P', $__astroPHP_M, $t17)[1]), 32); if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C151::f151(($l5 + 80) & 0xFFFFFFFF, $l1);
$t20 = $l5 + 80; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l18 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = $l5 + 88; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 296; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l1 + 288; $t25 = $l18; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l1 + 553; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l6 = ord($__astroPHP_M[$t26]);
$t27 = $l1 + 553; $t28 = $l6 | 1; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
C177::f177(($l5 + 32) & 0xFFFFFFFF, $l1, 1);
$t29 = $l5 + 36; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l11 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l5 + 32; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l10 = ord($__astroPHP_M[$t30]);
$t31 = $l1 + 553; $t32 = $l6; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$l10 = $l10;
$l6 = $l11;
$l9 = $l9;
$l11 = 0;
break 2;
} while (false);
do {
$t33 = $l1 + 296; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l6 = ((unpack('P', $__astroPHP_M, $t33)[1]) & 0xFFFFFFFF);
$l11 = $l6 & 255;
$t34 = ($l11 !== 126);
if ($t34) { break 1; }
$t35 = $l1 + 288; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 548; $t37 = __shru64((unpack('P', $__astroPHP_M, $t35)[1]), 32); if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
C151::f151(($l5 + 80) & 0xFFFFFFFF, $l1);
$t38 = $l5 + 80; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l18 = unpack('P', $__astroPHP_M, $t38)[1];
$t39 = $l5 + 88; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l1 + 296; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l1 + 288; $t43 = $l18; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
} while (false);
$t44 = C602::f602($l1);
$l9 = $t44;
do {
$t45 = $l1 + 296; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = (((((unpack('P', $__astroPHP_M, $t45)[1]) & 0xFFFFFFFF)) & 255) === 103);
if ($t46) { break 1; }
$l6 = 0;
$l10 = 255;
$l9 = $l9;
$l11 = (int)(($l11 === 126));
break 3;
} while (false);
$t47 = $l1 + 288; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 548; $t49 = __shru64((unpack('P', $__astroPHP_M, $t47)[1]), 32); if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
C151::f151(($l5 + 80) & 0xFFFFFFFF, $l1);
$t50 = $l5 + 80; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l18 = unpack('P', $__astroPHP_M, $t50)[1];
$t51 = $l5 + 88; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l1 + 296; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 288; $t55 = $l18; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l1 + 553; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$l10 = ord($__astroPHP_M[$t56]);
$t57 = $l1 + 553; $t58 = $l10 | 1; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255);
C177::f177(($l5 + 24) & 0xFFFFFFFF, $l1, 1);
$t59 = $l5 + 28; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l11 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l5 + 24; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$l12 = ord($__astroPHP_M[$t60]);
$t61 = $l1 + 553; $t62 = $l10; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255);
do {
$t63 = (($l6 & 255) === 126);
if ($t63) { break 1; }
$l10 = $l12;
$l6 = $l11;
$l9 = $l9;
$l11 = 0;
break 2;
} while (false);
C1504::f1504(($l5 + 16) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
$t64 = $l5 + 16; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l5 + 20; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = C903::f903(unpack('V', $__astroPHP_M, $t64)[1], unpack('V', $__astroPHP_M, $t65)[1]);
$l10 = $t66;
do {
$t67 = $l1 + 328; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l6 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l1 + 320; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = ($l6 !== (unpack('V', $__astroPHP_M, $t68)[1]));
if ($t69) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t70 = $l1 + 324; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = (((unpack('V', $__astroPHP_M, $t70)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t72 = $l10; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 328; $t74 = ($l6 + 1) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$l10 = $l12;
$l6 = $l11;
$l9 = $l9;
$l11 = 1;
} while (false);
$l6 = $l6;
$l10 = $l10;
$l9 = $l9;
$l11 = $l11;
} while (false);
$l11 = $l11;
$l12 = $l9;
$l10 = $l10;
$l13 = $l6;
do {
do {
do {
$t75 = $l5 + 68; if ($t75 < 0 || $t75 + 2 > $__astroPHP_N) __oob($t75);
$l6 = (ord($__astroPHP_M[$t75]) | (ord($__astroPHP_M[$t75 + 1]) << 8));
$t76 = $l6 & 12;
if ($t76) { break 1; }
$t77 = (($l6 & 162) === 0);
if ($t77) { break 3; }
$t78 = $l8 & 255;
if ($t78) { break 2; }
break 3;
} while (false);
$t79 = (($l8 & 255) === 0);
if ($t79) { break 2; }
} while (false);
$t80 = $l1 + 548; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = C904::f904($l3, unpack('V', $__astroPHP_M, $t80)[1]);
$l14 = $t81;
do {
$t82 = $l1 + 328; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l9 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l1 + 320; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = ($l9 !== (unpack('V', $__astroPHP_M, $t83)[1]));
if ($t84) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t85 = $l1 + 324; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = (((unpack('V', $__astroPHP_M, $t85)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t87 = $l14; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l1 + 328; $t89 = ($l9 + 1) & 0xFFFFFFFF; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
} while (false);
$l9 = $l6 & 8;
do {
do {
$t90 = (($l2 & 255) > 1);
if ($t90) { break 1; }
$t91 = $l1 + 552; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$t92 = (ord($__astroPHP_M[$t91])) & 1;
if ($t92) { break 2; }
} while (false);
C1615::f1615(($l5 + 8) & 0xFFFFFFFF, $l4);
$t93 = $l5 + 12; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l2 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = ($l2 === 0);
if ($t94) { break 1; }
$l15 = ($l1 + 320) & 0xFFFFFFFF;
$l2 = __mul32($l2, 20);
$t95 = $l5 + 8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l14 = unpack('V', $__astroPHP_M, $t95)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l16 = $l2;
$l14 = $l14;
$t96 = $l14; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = (($l14 + 4) & 0xFFFFFFFF); if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = C646::f646(unpack('V', $__astroPHP_M, $t96)[1], unpack('V', $__astroPHP_M, $t97)[1]);
$l17 = $t98;
do {
$t99 = $l1 + 328; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l2 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = $l1 + 320; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = ($l2 !== (unpack('V', $__astroPHP_M, $t100)[1]));
if ($t101) { break 1; }
C201::f201($l15);
} while (false);
$t102 = $l1 + 324; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = (((unpack('V', $__astroPHP_M, $t102)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t104 = $l17; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l1 + 328; $t106 = ($l2 + 1) & 0xFFFFFFFF; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$l16 = ($l16 + 4294967276) & 0xFFFFFFFF;
$l2 = $l16;
$l14 = ($l14 + 20) & 0xFFFFFFFF;
$t107 = $l16;
if ($t107) { continue 1; }
break;
}
} while (false);
do {
do {
$t108 = ($l9 === 0);
if ($t108) { break 1; }
$l2 = 2;
break 2;
} while (false);
do {
$t109 = (($l6 & 4) === 0);
if ($t109) { break 1; }
$l2 = 1;
break 2;
} while (false);
$l2 = ((($l6 >> (1 & 31)) & 1) + 4294967295) & 0xFFFFFFFF;
} while (false);
$l2 = $l2;
$t110 = $l1 + 548; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l9 = unpack('V', $__astroPHP_M, $t110)[1];
do {
do {
do {
$t111 = (($l10 & 255) !== 255);
if ($t111) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
do {
$t112 = $l1 + 544; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l17 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = $l17 + 8; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l14 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = $l14 + 16; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l16 = unpack('V', $__astroPHP_M, $t114)[1];
$t115 = ($l16 >= 8);
if ($t115) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l16 = (($l16 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t116 = $l14; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = ($l16 < (unpack('V', $__astroPHP_M, $t116)[1]));
if ($t117) { break 1; }
$t118 = $l14 + 16; $t119 = $l16; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$l1 = $l16;
} while (false);
$l14 = $l1;
$l1 = $l14;
do {
$t120 = $l14;
if ($t120) { break 1; }
$t121 = C1786::f1786($l17, 4, 8);
$l1 = $t121;
} while (false);
$l1 = $l1;
$t122 = ($l1 === 0);
if ($t122) { break 2; }
$t123 = $l1 + 4; $t124 = $l13; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l1; $t126 = $l10; if ($t125 < 0 || $t125 + 1 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255);
$l1 = $l1;
} while (false);
$t127 = $l0 + 4; $t128 = $l9; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l0; $t130 = $l3; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l0 + 45; $t132 = $l2; if ($t131 < 0 || $t131 + 1 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255);
$t133 = $l0 + 44; $t134 = $l11; if ($t133 < 0 || $t133 + 1 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255);
$t135 = $l0 + 40; $t136 = 4294967295; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l0 + 36; $t138 = $l1; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l0 + 32; $t140 = $l12; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l0 + 28; $t142 = $l7; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l0 + 24; $t144 = $l8; if ($t143 < 0 || $t143 + 1 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255);
$t145 = $l4; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$t146 = $l0 + 8; $t147 = unpack('P', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = $l4 + 8; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$t149 = $l0 + 16; $t150 = unpack('P', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
$t151 = $l0 + 47; $t152 = ($l6 & 128) >> (7 & 31); if ($t151 < 0 || $t151 + 1 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255);
$t153 = $l0 + 46; $t154 = ($l6 >> (5 & 31)) & 1; if ($t153 < 0 || $t153 + 1 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255);
$__astroPHP_G0 = ($l5 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
