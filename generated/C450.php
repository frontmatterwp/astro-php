<?php
namespace AstroPHP\Internal\Generated;
final class C450 {
public static function f450($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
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
$l2 = ($__astroPHP_G0 - 256) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l15 = unpack('P', $__astroPHP_M, $t0)[1];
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l16 = unpack('P', $__astroPHP_M, $t1)[1];
$l3 = ($l16 & 0xFFFFFFFF);
$l4 = $l3 & 255;
$t2 = ($l4 + 4294967189) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 4; } else { break 1; }
} while (false);
do {
$t3 = $l4;
if ($t3) { break 1; }
$l1 = 0;
$l3 = 255;
break 20;
} while (false);
$t4 = ($l4 === 167);
if ($t4) { break 4; }
} while (false);
do {
$t5 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t5) { break 1; }
$t6 = $l1 + 298; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = (((ord($__astroPHP_M[$t6])) & 1) === 0);
if ($t7) { break 1; }
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t8 = $l1 + 292; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 548; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C151::f151(($l2 + 144) & 0xFFFFFFFF, $l1);
$t11 = $l2 + 144; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l15 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 152; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 296; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 288; $t16 = $l15; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
C450::f450(($l2 + 8) & 0xFFFFFFFF, $l1);
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l3 = ord($__astroPHP_M[$t18]);
break 18;
} while (false);
$t19 = $l1 + 312; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l17 = unpack('P', $__astroPHP_M, $t19)[1];
$t20 = $l1 + 312; $t21 = 0; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 72; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l2 + 72; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l1 + 64; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l2 + 64; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l1 + 328; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l2 + 140; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 548; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l2 + 136; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 206; if ($t34 < 0 || $t34 + 2 > $__astroPHP_N) __oob($t34);
$t35 = $l2 + 100; $t36 = (ord($__astroPHP_M[$t34]) | (ord($__astroPHP_M[$t34 + 1]) << 8)); if ($t35 < 0 || $t35 + 2 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255);
$t37 = $l1 + 36; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l2 + 96; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1 + 56; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l2 + 92; $t42 = unpack('V', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1 + 160; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l4 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l2 + 84; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l2 + 112; $t47 = $l15; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l2 + 120; $t49 = $l16; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l2 + 80; $t51 = ($l4) ? 2147483649 : 2147483648; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 128; $t53 = $l17; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$l4 = ($l15 & 0xFFFFFFFF);
do {
$t54 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t54) { break 1; }
$t55 = $l1 + 298; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$t56 = (((ord($__astroPHP_M[$t55])) & 1) === 0);
if ($t56) { break 1; }
C150::f150($l1, $l4, ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t57 = $l1 + 292; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 548; $t59 = unpack('V', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
C151::f151(($l2 + 144) & 0xFFFFFFFF, $l1);
$t60 = $l2 + 144; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l15 = unpack('P', $__astroPHP_M, $t60)[1];
$t61 = $l2 + 152; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$l16 = unpack('P', $__astroPHP_M, $t61)[1];
$t62 = $l1 + 296; $t63 = $l16; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l1 + 288; $t65 = $l15; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$l3 = ($l16 & 0xFFFFFFFF);
$t66 = (($l3 & 255) === 130);
if ($t66) { break 3; }
$t67 = (((($l3 + 4294967292) & 0xFFFFFFFF) & 255) >= 88);
if ($t67) { break 4; }
$t68 = $l1 + 304; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l3 = ($l15 & 0xFFFFFFFF);
$t69 = C1770::f1770(((unpack('V', $__astroPHP_M, $t68)[1]) + $l3) & 0xFFFFFFFF, ((((__shru64($l15, 32)) & 0xFFFFFFFF)) - $l3) & 0xFFFFFFFF, 1079780, 6);
$t70 = ($t69 === 0);
if ($t70) { break 14; }
$t71 = $l1 + 308; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l5 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l1 + 304; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l6 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l1 + 288; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$l15 = unpack('P', $__astroPHP_M, $t73)[1];
$l7 = ($l15 & 0xFFFFFFFF);
$l3 = ($l7 + 6) & 0xFFFFFFFF;
$t74 = $l3;
if ($t74) { break 5; }
break 10;
} while (false);
$l4 = ($l15 & 0xFFFFFFFF);
do {
$t75 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t75) { break 1; }
$t76 = $l1 + 298; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$t77 = (((ord($__astroPHP_M[$t76])) & 1) === 0);
if ($t77) { break 1; }
C150::f150($l1, $l4, ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t78 = $l1 + 292; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = $l1 + 548; $t80 = unpack('V', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
C151::f151(($l2 + 144) & 0xFFFFFFFF, $l1);
$t81 = $l2 + 144; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$l15 = unpack('P', $__astroPHP_M, $t81)[1];
$t82 = $l2 + 152; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$l16 = unpack('P', $__astroPHP_M, $t82)[1];
$t83 = $l1 + 296; $t84 = $l16; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l1 + 288; $t86 = $l15; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = (((($l16 & 0xFFFFFFFF)) & 255) !== 102);
if ($t87) { break 5; }
$t88 = $l1 + 548; $t89 = __shru64($l15, 32); if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
C151::f151(($l2 + 144) & 0xFFFFFFFF, $l1);
$t90 = $l2 + 144; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$l15 = unpack('P', $__astroPHP_M, $t90)[1];
$t91 = $l2 + 152; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$t92 = $l1 + 296; $t93 = unpack('P', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
__st64($__astroPHP_M, $t92, $t93);
$t94 = $l1 + 288; $t95 = $l15; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
C451::f451(($l2 + 56) & 0xFFFFFFFF, $l1);
$t96 = $l2 + 60; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l5 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = $l2 + 56; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$l6 = ord($__astroPHP_M[$t97]);
C452::f452($l1, 132);
$t98 = $l1 + 548; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l8 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = $l1 + 544; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l9 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = $l9 + 8; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l3 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = $l3 + 16; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l7 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = ($l7 >= 20);
if ($t102) { break 6; }
$l1 = 0;
break 7;
} while (false);
$t103 = C453::f453($l1);
$l1 = $t103;
$l3 = 0;
break 15;
} while (false);
$t104 = C454::f454($l1, $l4, 1);
$l1 = $t104;
$l3 = 2;
break 12;
} while (false);
$l3 = $l3 & 255;
$t105 = ($l3 === 141);
if ($t105) { break 5; }
do {
$t106 = ($l3 === 96);
if ($t106) { break 1; }
C138::f138($l1);
C309::f309(($l2 + 64) & 0xFFFFFFFF);
$l3 = 255;
break 14;
} while (false);
C455::f455(($l2 + 48) & 0xFFFFFFFF, $l1, $l4);
do {
$t107 = $l2 + 48; if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$l3 = ord($__astroPHP_M[$t107]);
$t108 = ($l3 === 255);
if ($t108) { break 1; }
$t109 = $l2 + 52; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l1 = unpack('V', $__astroPHP_M, $t109)[1];
$l3 = $l3;
break 12;
} while (false);
C450::f450(($l2 + 40) & 0xFFFFFFFF, $l1);
$t110 = $l2 + 44; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l1 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = $l2 + 40; if ($t111 < 0 || $t111 + 1 > $__astroPHP_N) __oob($t111);
$l3 = ord($__astroPHP_M[$t111]);
break 11;
} while (false);
do {
do {
$t112 = ($l5 > $l3);
if ($t112) { break 1; }
$l8 = (int)(($l5 === $l3));
break 2;
} while (false);
$t113 = (($l6 + $l3) & 0xFFFFFFFF); if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$l8 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t113])))) > __s32(4294967231)));
} while (false);
$t114 = $l8;
if ($t114) { break 5; }
$l3 = 0;
break 6;
} while (false);
$t115 = C456::f456($l1, $l4, 1);
$l1 = $t115;
$l3 = 3;
break 11;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t116 = $l3; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = ($l7 < (unpack('V', $__astroPHP_M, $t116)[1]));
if ($t117) { break 1; }
$t118 = $l3 + 16; $t119 = $l7; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$l1 = $l7;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t120 = $l3;
if ($t120) { break 1; }
$t121 = C1786::f1786($l9, 4, 20);
$l1 = $t121;
} while (false);
$l1 = $l1;
$t122 = ($l1 === 0);
if ($t122) { break 4; }
$t123 = $l1 + 16; $t124 = 4294967295; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l1 + 8; $t126 = $l6; if ($t125 < 0 || $t125 + 1 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255);
$t127 = $l1 + 4; $t128 = $l8; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l1; $t130 = $l4; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l1 + 12; $t132 = $l5; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$l1 = $l1;
$l3 = 4;
break 9;
} while (false);
__copy($__astroPHP_M, ($l2 + 144) & 0xFFFFFFFF, ($l2 + 64) & 0xFFFFFFFF, 80);
C457::f457($l1, ($l2 + 144) & 0xFFFFFFFF);
$l1 = 0;
$l3 = 255;
break 7;
} while (false);
$l5 = ($l5 - $l3) & 0xFFFFFFFF;
$l3 = ($l6 + $l3) & 0xFFFFFFFF;
} while (false);
$l5 = $l5;
$l3 = $l3;
$t133 = ($l3 === 0);
if ($t133) { break 3; }
do {
do {
$t134 = $l5;
if ($t134) { break 1; }
$l3 = 4294967295;
break 2;
} while (false);
do {
$t135 = $l3; if ($t135 < 0 || $t135 + 1 > $__astroPHP_N) __oob($t135);
$l6 = __s8_32(ord($__astroPHP_M[$t135]));
$t136 = (__s32($l6) <= __s32(4294967295));
if ($t136) { break 1; }
$l3 = $l6 & 255;
break 2;
} while (false);
$l8 = ($l3 + ((int)(($l5 !== 0)))) & 0xFFFFFFFF;
$t137 = $l8; if ($t137 < 0 || $t137 + 1 > $__astroPHP_N) __oob($t137);
$l5 = (ord($__astroPHP_M[$t137])) & 63;
$l3 = $l6 & 31;
do {
$t138 = ($l6 > 4294967263);
if ($t138) { break 1; }
$l3 = (($l3 << (6 & 31)) & 0xFFFFFFFF) | $l5;
break 2;
} while (false);
$t139 = $l8 + 1; if ($t139 < 0 || $t139 + 1 > $__astroPHP_N) __oob($t139);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t139])) & 63);
do {
$t140 = ($l6 >= 4294967280);
if ($t140) { break 1; }
$l3 = $l5 | (($l3 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$t141 = $l8 + 2; if ($t141 < 0 || $t141 + 1 > $__astroPHP_N) __oob($t141);
$l3 = ((($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t141])) & 63)) | ((($l3 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
do {
$t142 = ($l3 + 1) & 0xFFFFFFFF;
if ($t142 === 0) { break 1; } elseif ($t142 === 1) { break 4; } elseif ($t142 === 2) { break 4; } elseif ($t142 === 3) { break 4; } elseif ($t142 === 4) { break 4; } elseif ($t142 === 5) { break 4; } elseif ($t142 === 6) { break 4; } elseif ($t142 === 7) { break 4; } elseif ($t142 === 8) { break 4; } elseif ($t142 === 9) { break 4; } elseif ($t142 === 10) { break 1; } elseif ($t142 === 11) { break 1; } elseif ($t142 === 12) { break 4; } elseif ($t142 === 13) { break 4; } elseif ($t142 === 14) { break 1; } elseif ($t142 === 15) { break 4; } elseif ($t142 === 16) { break 4; } elseif ($t142 === 17) { break 4; } elseif ($t142 === 18) { break 4; } elseif ($t142 === 19) { break 4; } elseif ($t142 === 20) { break 4; } elseif ($t142 === 21) { break 4; } elseif ($t142 === 22) { break 4; } elseif ($t142 === 23) { break 4; } elseif ($t142 === 24) { break 4; } elseif ($t142 === 25) { break 4; } elseif ($t142 === 26) { break 4; } elseif ($t142 === 27) { break 4; } elseif ($t142 === 28) { break 4; } elseif ($t142 === 29) { break 4; } elseif ($t142 === 30) { break 4; } elseif ($t142 === 31) { break 4; } elseif ($t142 === 32) { break 4; } elseif ($t142 === 33) { break 1; } elseif ($t142 === 34) { break 4; } elseif ($t142 === 35) { break 4; } elseif ($t142 === 36) { break 4; } elseif ($t142 === 37) { break 4; } elseif ($t142 === 38) { break 4; } elseif ($t142 === 39) { break 4; } elseif ($t142 === 40) { break 4; } elseif ($t142 === 41) { break 4; } elseif ($t142 === 42) { break 4; } elseif ($t142 === 43) { break 4; } elseif ($t142 === 44) { break 4; } elseif ($t142 === 45) { break 4; } elseif ($t142 === 46) { break 4; } elseif ($t142 === 47) { break 4; } elseif ($t142 === 48) { break 1; } elseif ($t142 === 49) { break 4; } elseif ($t142 === 50) { break 4; } elseif ($t142 === 51) { break 4; } elseif ($t142 === 52) { break 4; } elseif ($t142 === 53) { break 4; } elseif ($t142 === 54) { break 4; } elseif ($t142 === 55) { break 4; } elseif ($t142 === 56) { break 4; } elseif ($t142 === 57) { break 4; } elseif ($t142 === 58) { break 4; } elseif ($t142 === 59) { break 4; } elseif ($t142 === 60) { break 4; } elseif ($t142 === 61) { break 4; } elseif ($t142 === 62) { break 4; } elseif ($t142 === 63) { break 1; } else { break 4; }
} while (false);
do {
$t143 = $l1 + 296; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
$t144 = (((((((unpack('P', $__astroPHP_M, $t143)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t144) { break 1; }
$t145 = $l1 + 298; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$t146 = (((ord($__astroPHP_M[$t145])) & 1) === 0);
if ($t146) { break 1; }
C150::f150($l1, $l7, ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t147 = $l1 + 292; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$t148 = $l1 + 548; $t149 = unpack('V', $__astroPHP_M, $t147)[1]; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
C151::f151(($l2 + 144) & 0xFFFFFFFF, $l1);
$t150 = $l2 + 144; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
$l15 = unpack('P', $__astroPHP_M, $t150)[1];
$t151 = $l2 + 152; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
$t152 = $l1 + 296; $t153 = unpack('P', $__astroPHP_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroPHP_N) __oob($t152);
__st64($__astroPHP_M, $t152, $t153);
$t154 = $l1 + 288; $t155 = $l15; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
__st64($__astroPHP_M, $t154, $t155);
C458::f458(($l2 + 228) & 0xFFFFFFFF, $l1);
C1615::f1615(($l2 + 32) & 0xFFFFFFFF, ($l2 + 228) & 0xFFFFFFFF);
$t156 = $l2 + 32; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$t157 = $l2 + 36; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$t158 = C459::f459(unpack('V', $__astroPHP_M, $t156)[1], unpack('V', $__astroPHP_M, $t157)[1]);
$l10 = $t158;
$t159 = $l1 + 288; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
$l15 = unpack('P', $__astroPHP_M, $t159)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t160 = $l1 + 296; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
$l3 = ((unpack('P', $__astroPHP_M, $t160)[1]) & 0xFFFFFFFF);
$t161 = (($l3 & 255) + 4294967166) & 0xFFFFFFFF;
if ($t161 === 0) { break 2; } elseif ($t161 === 1) { break 3; } elseif ($t161 === 2) { break 3; } elseif ($t161 === 3) { break 3; } elseif ($t161 === 4) { break 3; } elseif ($t161 === 5) { break 3; } elseif ($t161 === 6) { break 3; } elseif ($t161 === 7) { break 3; } elseif ($t161 === 8) { break 3; } elseif ($t161 === 9) { break 3; } elseif ($t161 === 10) { break 3; } elseif ($t161 === 11) { break 1; } else { break 3; }
} while (false);
do {
$t162 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t162) { break 1; }
$t163 = $l1 + 298; if ($t163 < 0 || $t163 + 1 > $__astroPHP_N) __oob($t163);
$t164 = (((ord($__astroPHP_M[$t163])) & 1) === 0);
if ($t164) { break 1; }
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t165 = $l1 + 292; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$t166 = $l1 + 548; $t167 = unpack('V', $__astroPHP_M, $t165)[1]; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
C151::f151(($l2 + 144) & 0xFFFFFFFF, $l1);
$t168 = $l2 + 144; if ($t168 < 0 || $t168 + 8 > $__astroPHP_N) __oob($t168);
$l15 = unpack('P', $__astroPHP_M, $t168)[1];
$t169 = $l2 + 152; if ($t169 < 0 || $t169 + 8 > $__astroPHP_N) __oob($t169);
$l16 = unpack('P', $__astroPHP_M, $t169)[1];
$t170 = $l1 + 296; $t171 = $l16; if ($t170 < 0 || $t170 + 8 > $__astroPHP_N) __oob($t170);
__st64($__astroPHP_M, $t170, $t171);
$t172 = $l1 + 288; $t173 = $l15; if ($t172 < 0 || $t172 + 8 > $__astroPHP_N) __oob($t172);
__st64($__astroPHP_M, $t172, $t173);
do {
$t174 = (((($l16 & 0xFFFFFFFF)) & 255) !== 130);
if ($t174) { break 1; }
$t175 = $l1 + 548; $t176 = __shru64($l15, 32); if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
C151::f151(($l2 + 144) & 0xFFFFFFFF, $l1);
$t177 = $l2 + 144; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
$l15 = unpack('P', $__astroPHP_M, $t177)[1];
$t178 = $l2 + 152; if ($t178 < 0 || $t178 + 8 > $__astroPHP_N) __oob($t178);
$t179 = $l1 + 296; $t180 = unpack('P', $__astroPHP_M, $t178)[1]; if ($t179 < 0 || $t179 + 8 > $__astroPHP_N) __oob($t179);
__st64($__astroPHP_M, $t179, $t180);
$t181 = $l1 + 288; $t182 = $l15; if ($t181 < 0 || $t181 + 8 > $__astroPHP_N) __oob($t181);
__st64($__astroPHP_M, $t181, $t182);
} while (false);
$t183 = $l1 + 548; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$l6 = unpack('V', $__astroPHP_M, $t183)[1];
$t184 = $l10;
if ($t184) { break 3; }
C1743::f1743(($l2 + 24) & 0xFFFFFFFF, $l6);
$t185 = $l1 + 540; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$l7 = unpack('V', $__astroPHP_M, $t185)[1];
$t186 = $l2 + 28; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$l9 = unpack('V', $__astroPHP_M, $t186)[1];
$t187 = $l2 + 24; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l11 = unpack('V', $__astroPHP_M, $t187)[1];
$t188 = $l1 + 544; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$l5 = unpack('V', $__astroPHP_M, $t188)[1];
$t189 = $l5 + 8; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$l8 = unpack('V', $__astroPHP_M, $t189)[1];
$t190 = $l8 + 16; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$l12 = unpack('V', $__astroPHP_M, $t190)[1];
$t191 = ($l12 >= 104);
if ($t191) { break 4; }
$l3 = 0;
break 5;
} while (false);
do {
$t192 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t192) { break 1; }
$t193 = $l1 + 298; if ($t193 < 0 || $t193 + 1 > $__astroPHP_N) __oob($t193);
$t194 = (((ord($__astroPHP_M[$t193])) & 1) === 0);
if ($t194) { break 1; }
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t195 = $l1 + 292; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$t196 = $l1 + 548; $t197 = unpack('V', $__astroPHP_M, $t195)[1]; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroPHP_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroPHP_M[$t196 + 3] = chr(($t197 >> 24) & 255);
C151::f151(($l2 + 144) & 0xFFFFFFFF, $l1);
$t198 = $l2 + 144; if ($t198 < 0 || $t198 + 8 > $__astroPHP_N) __oob($t198);
$l15 = unpack('P', $__astroPHP_M, $t198)[1];
$t199 = $l2 + 152; if ($t199 < 0 || $t199 + 8 > $__astroPHP_N) __oob($t199);
$t200 = $l1 + 296; $t201 = unpack('P', $__astroPHP_M, $t199)[1]; if ($t200 < 0 || $t200 + 8 > $__astroPHP_N) __oob($t200);
__st64($__astroPHP_M, $t200, $t201);
$t202 = $l1 + 288; $t203 = $l15; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
__st64($__astroPHP_M, $t202, $t203);
} while (false);
$t204 = $l1 + 308; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$l3 = unpack('V', $__astroPHP_M, $t204)[1];
$t205 = $l1 + 304; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$l5 = unpack('V', $__astroPHP_M, $t205)[1];
do {
do {
$t206 = $l1 + 548; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$l7 = unpack('V', $__astroPHP_M, $t206)[1];
$t207 = ($l7 === 0);
if ($t207) { break 1; }
do {
do {
$t208 = ($l3 > $l7);
if ($t208) { break 1; }
$l6 = (int)(($l3 === $l7));
break 2;
} while (false);
$t209 = (($l5 + $l7) & 0xFFFFFFFF); if ($t209 < 0 || $t209 + 1 > $__astroPHP_N) __oob($t209);
$l6 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t209])))) > __s32(4294967231)));
} while (false);
$t210 = $l6;
if ($t210) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l3 = ($l3 - $l7) & 0xFFFFFFFF;
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
} while (false);
$l3 = $l3;
do {
do {
$l5 = $l5;
$t211 = ($l5 === 0);
if ($t211) { break 1; }
C1896::f1896(($l2 + 144) & 0xFFFFFFFF, $l5, $l3, 1079786, 8);
C136::f136(($l2 + 244) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF);
$t212 = $l2 + 244; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$t213 = unpack('V', $__astroPHP_M, $t212)[1];
if ($t213) { break 2; }
} while (false);
$t214 = C460::f460($l1, $l4, 1);
$l1 = $t214;
$l3 = 1;
break 11;
} while (false);
$t215 = $l2 + 248; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$l12 = unpack('V', $__astroPHP_M, $t215)[1];
$l9 = ($l12 + $l7) & 0xFFFFFFFF;
$t216 = $l1 + 64; $t217 = $l9; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255); $__astroPHP_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroPHP_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroPHP_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l1 + 48; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$t219 = $l1 + 56; $t220 = ((unpack('V', $__astroPHP_M, $t218)[1]) + $l9) & 0xFFFFFFFF; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = C461::f461($l1);
$l3 = $t221;
$t222 = $l1 + 208; $t223 = $l3; if ($t222 < 0 || $t222 + 1 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255);
$t224 = $l1 + 72; if ($t224 < 0 || $t224 + 8 > $__astroPHP_N) __oob($t224);
$l15 = ((unpack('P', $__astroPHP_M, $t224)[1]) & -256) | ($l3 & 255);
$t225 = $l1 + 72; $t226 = $l15; if ($t225 < 0 || $t225 + 8 > $__astroPHP_N) __oob($t225);
__st64($__astroPHP_M, $t225, $t226);
$t227 = $l1 + 56; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$t228 = $l1 + 48; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$t229 = $l1 + 64; if ($t229 < 0 || $t229 + 8 > $__astroPHP_N) __oob($t229);
$l17 = unpack('P', $__astroPHP_M, $t229)[1];
$l16 = (((((unpack('V', $__astroPHP_M, $t227)[1]) - (unpack('V', $__astroPHP_M, $t228)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l17 & 4294967295);
$t230 = $l1 + 64; $t231 = $l16; if ($t230 < 0 || $t230 + 8 > $__astroPHP_N) __oob($t230);
__st64($__astroPHP_M, $t230, $t231);
do {
$t232 = $l1 + 200; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$l3 = unpack('V', $__astroPHP_M, $t232)[1];
$t233 = $l1 + 184; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$l11 = unpack('V', $__astroPHP_M, $t233)[1];
$t234 = ($l3 >= $l11);
if ($t234) { break 1; }
$l8 = ($l17 & 0xFFFFFFFF);
$l3 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l11 << (4 & 31)) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$t235 = $l1 + 180; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$l3 = ((($l3 + (unpack('V', $__astroPHP_M, $t235)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t236 = $l3; $t237 = $l8; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255); $__astroPHP_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroPHP_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroPHP_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = (($l3 + 5) & 0xFFFFFFFF); $t239 = 0; if ($t238 < 0 || $t238 + 1 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255);
$l6 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l5 = $l6;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t240 = $l6;
if ($t240) { continue 1; }
break;
}
$t241 = $l1 + 200; $t242 = $l11; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255); $__astroPHP_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroPHP_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroPHP_M[$t241 + 3] = chr(($t242 >> 24) & 255);
} while (false);
$t243 = $l1 + 288; $t244 = $l16; if ($t243 < 0 || $t243 + 8 > $__astroPHP_N) __oob($t243);
__st64($__astroPHP_M, $t243, $t244);
$t245 = $l1 + 72; $t246 = 0; if ($t245 < 0 || $t245 + 8 > $__astroPHP_N) __oob($t245);
__st64($__astroPHP_M, $t245, $t246);
$t247 = $l1 + 64; $t248 = 0; if ($t247 < 0 || $t247 + 8 > $__astroPHP_N) __oob($t247);
__st64($__astroPHP_M, $t247, $t248);
$t249 = $l1 + 204; $t250 = 0; if ($t249 < 0 || $t249 + 2 > $__astroPHP_N) __oob($t249);
$__astroPHP_M[$t249] = chr($t250 & 255); $__astroPHP_M[$t249 + 1] = chr(($t250 >> 8) & 255);
$t251 = $l1 + 296; $t252 = $l15; if ($t251 < 0 || $t251 + 8 > $__astroPHP_N) __oob($t251);
__st64($__astroPHP_M, $t251, $t252);
$t253 = $l1 + 308; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
$l3 = unpack('V', $__astroPHP_M, $t253)[1];
$t254 = $l1 + 304; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$l5 = unpack('V', $__astroPHP_M, $t254)[1];
do {
do {
$t255 = ($l9 === 0);
if ($t255) { break 1; }
do {
do {
$t256 = ($l3 > $l9);
if ($t256) { break 1; }
$l6 = (int)(($l3 === $l9));
break 2;
} while (false);
$t257 = (($l5 + $l9) & 0xFFFFFFFF); if ($t257 < 0 || $t257 + 1 > $__astroPHP_N) __oob($t257);
$l6 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t257])))) > __s32(4294967231)));
} while (false);
$t258 = $l6;
if ($t258) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l6 = ($l3 - $l9) & 0xFFFFFFFF;
$l8 = ($l5 + $l9) & 0xFFFFFFFF;
} while (false);
$l11 = $l6;
do {
$l13 = $l8;
$t259 = ($l13 === 0);
if ($t259) { break 1; }
$l14 = $l12;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l3;
$l6 = ($l13 + $l12) & 0xFFFFFFFF;
do {
do {
do {
$l8 = ($l11 - $l12) & 0xFFFFFFFF;
$t260 = ($l8 > 7);
if ($t260) { break 1; }
$t261 = ($l11 !== $l12);
if ($t261) { break 2; }
$l5 = 0;
break 5;
} while (false);
C1908::f1908(($l2 + 16) & 0xFFFFFFFF, 62, $l6, $l8);
do {
$t262 = $l2 + 16; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$t263 = ((unpack('V', $__astroPHP_M, $t262)[1]) === 1);
if ($t263) { break 1; }
$l5 = 0;
break 5;
} while (false);
$t264 = $l2 + 20; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$l3 = unpack('V', $__astroPHP_M, $t264)[1];
break 2;
} while (false);
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l3 = $l3;
$t265 = (($l6 + $l3) & 0xFFFFFFFF); if ($t265 < 0 || $t265 + 1 > $__astroPHP_N) __oob($t265);
$t266 = ((ord($__astroPHP_M[$t265])) !== 62);
if ($t266) { break 1; }
$l3 = $l3;
break 3;
} while (false);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l5;
$t267 = ($l8 !== $l5);
if ($t267) { continue 1; }
break;
}
$l5 = 0;
break 3;
} while (false);
do {
$l3 = ($l3 + $l12) & 0xFFFFFFFF;
$t268 = ($l3 >= $l11);
if ($t268) { break 1; }
$t269 = (($l13 + $l3) & 0xFFFFFFFF); if ($t269 < 0 || $t269 + 1 > $__astroPHP_N) __oob($t269);
$t270 = ((ord($__astroPHP_M[$t269])) !== 62);
if ($t270) { break 1; }
$l3 = $l3;
$l5 = 1;
break 3;
} while (false);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l5;
$t271 = ($l11 >= $l5);
if ($t271) { continue 1; }
break;
}
$l5 = 0;
} while (false);
$l11 = ($l5) ? (((($l9 + $l3) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF) : $l9;
$t272 = $l1 + 64; $t273 = $l11; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$__astroPHP_M[$t272] = chr($t273 & 255); $__astroPHP_M[$t272 + 1] = chr(($t273 >> 8) & 255); $__astroPHP_M[$t272 + 2] = chr(($t273 >> 16) & 255); $__astroPHP_M[$t272 + 3] = chr(($t273 >> 24) & 255);
$t274 = $l1 + 48; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$t275 = $l1 + 56; $t276 = ((unpack('V', $__astroPHP_M, $t274)[1]) + $l11) & 0xFFFFFFFF; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$__astroPHP_M[$t275] = chr($t276 & 255); $__astroPHP_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroPHP_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroPHP_M[$t275 + 3] = chr(($t276 >> 24) & 255);
$t277 = C461::f461($l1);
$l3 = $t277;
$t278 = $l1 + 208; $t279 = $l3; if ($t278 < 0 || $t278 + 1 > $__astroPHP_N) __oob($t278);
$__astroPHP_M[$t278] = chr($t279 & 255);
$t280 = $l1 + 72; if ($t280 < 0 || $t280 + 8 > $__astroPHP_N) __oob($t280);
$l15 = ((unpack('P', $__astroPHP_M, $t280)[1]) & -256) | ($l3 & 255);
$t281 = $l1 + 72; $t282 = $l15; if ($t281 < 0 || $t281 + 8 > $__astroPHP_N) __oob($t281);
__st64($__astroPHP_M, $t281, $t282);
$t283 = $l1 + 56; if ($t283 < 0 || $t283 + 4 > $__astroPHP_N) __oob($t283);
$t284 = $l1 + 48; if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$t285 = $l1 + 64; if ($t285 < 0 || $t285 + 8 > $__astroPHP_N) __oob($t285);
$l17 = unpack('P', $__astroPHP_M, $t285)[1];
$l16 = (((((unpack('V', $__astroPHP_M, $t283)[1]) - (unpack('V', $__astroPHP_M, $t284)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l17 & 4294967295);
$t286 = $l1 + 64; $t287 = $l16; if ($t286 < 0 || $t286 + 8 > $__astroPHP_N) __oob($t286);
__st64($__astroPHP_M, $t286, $t287);
do {
$t288 = $l1 + 200; if ($t288 < 0 || $t288 + 4 > $__astroPHP_N) __oob($t288);
$l3 = unpack('V', $__astroPHP_M, $t288)[1];
$t289 = $l1 + 184; if ($t289 < 0 || $t289 + 4 > $__astroPHP_N) __oob($t289);
$l12 = unpack('V', $__astroPHP_M, $t289)[1];
$t290 = ($l3 >= $l12);
if ($t290) { break 1; }
$l8 = ($l17 & 0xFFFFFFFF);
$l3 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l12 << (4 & 31)) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$t291 = $l1 + 180; if ($t291 < 0 || $t291 + 4 > $__astroPHP_N) __oob($t291);
$l3 = ((($l3 + (unpack('V', $__astroPHP_M, $t291)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t292 = $l3; $t293 = $l8; if ($t292 < 0 || $t292 + 4 > $__astroPHP_N) __oob($t292);
$__astroPHP_M[$t292] = chr($t293 & 255); $__astroPHP_M[$t292 + 1] = chr(($t293 >> 8) & 255); $__astroPHP_M[$t292 + 2] = chr(($t293 >> 16) & 255); $__astroPHP_M[$t292 + 3] = chr(($t293 >> 24) & 255);
$t294 = (($l3 + 5) & 0xFFFFFFFF); $t295 = 0; if ($t294 < 0 || $t294 + 1 > $__astroPHP_N) __oob($t294);
$__astroPHP_M[$t294] = chr($t295 & 255);
$l6 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l5 = $l6;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t296 = $l6;
if ($t296) { continue 1; }
break;
}
$t297 = $l1 + 200; $t298 = $l12; if ($t297 < 0 || $t297 + 4 > $__astroPHP_N) __oob($t297);
$__astroPHP_M[$t297] = chr($t298 & 255); $__astroPHP_M[$t297 + 1] = chr(($t298 >> 8) & 255); $__astroPHP_M[$t297 + 2] = chr(($t298 >> 16) & 255); $__astroPHP_M[$t297 + 3] = chr(($t298 >> 24) & 255);
} while (false);
$t299 = $l1 + 288; $t300 = $l16; if ($t299 < 0 || $t299 + 8 > $__astroPHP_N) __oob($t299);
__st64($__astroPHP_M, $t299, $t300);
$t301 = $l1 + 72; $t302 = 0; if ($t301 < 0 || $t301 + 8 > $__astroPHP_N) __oob($t301);
__st64($__astroPHP_M, $t301, $t302);
$t303 = $l1 + 64; $t304 = 0; if ($t303 < 0 || $t303 + 8 > $__astroPHP_N) __oob($t303);
__st64($__astroPHP_M, $t303, $t304);
$t305 = $l1 + 204; $t306 = 0; if ($t305 < 0 || $t305 + 2 > $__astroPHP_N) __oob($t305);
$__astroPHP_M[$t305] = chr($t306 & 255); $__astroPHP_M[$t305 + 1] = chr(($t306 >> 8) & 255);
$t307 = $l1 + 296; $t308 = $l15; if ($t307 < 0 || $t307 + 8 > $__astroPHP_N) __oob($t307);
__st64($__astroPHP_M, $t307, $t308);
do {
$t309 = $l10;
if ($t309) { break 1; }
$t310 = $l1 + 540; if ($t310 < 0 || $t310 + 4 > $__astroPHP_N) __oob($t310);
$l8 = unpack('V', $__astroPHP_M, $t310)[1];
do {
do {
$t311 = $l1 + 544; if ($t311 < 0 || $t311 + 4 > $__astroPHP_N) __oob($t311);
$l5 = unpack('V', $__astroPHP_M, $t311)[1];
$t312 = $l5 + 8; if ($t312 < 0 || $t312 + 4 > $__astroPHP_N) __oob($t312);
$l6 = unpack('V', $__astroPHP_M, $t312)[1];
$t313 = $l6 + 16; if ($t313 < 0 || $t313 + 4 > $__astroPHP_N) __oob($t313);
$l12 = unpack('V', $__astroPHP_M, $t313)[1];
$t314 = ($l12 >= 104);
if ($t314) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l12 = (($l12 + 4294967192) & 0xFFFFFFFF) & 4294967292;
$t315 = $l6; if ($t315 < 0 || $t315 + 4 > $__astroPHP_N) __oob($t315);
$t316 = ($l12 < (unpack('V', $__astroPHP_M, $t315)[1]));
if ($t316) { break 1; }
$t317 = $l6 + 16; $t318 = $l12; if ($t317 < 0 || $t317 + 4 > $__astroPHP_N) __oob($t317);
$__astroPHP_M[$t317] = chr($t318 & 255); $__astroPHP_M[$t317 + 1] = chr(($t318 >> 8) & 255); $__astroPHP_M[$t317 + 2] = chr(($t318 >> 16) & 255); $__astroPHP_M[$t317 + 3] = chr(($t318 >> 24) & 255);
$l3 = $l12;
} while (false);
$l6 = $l3;
$l3 = $l6;
do {
$t319 = $l6;
if ($t319) { break 1; }
$t320 = C1786::f1786($l5, 4, 104);
$l3 = $t320;
} while (false);
$l3 = $l3;
$t321 = ($l3 === 0);
if ($t321) { break 9; }
$t322 = $l3 + 100; $t323 = $l8; if ($t322 < 0 || $t322 + 4 > $__astroPHP_N) __oob($t322);
$__astroPHP_M[$t322] = chr($t323 & 255); $__astroPHP_M[$t322 + 1] = chr(($t323 >> 8) & 255); $__astroPHP_M[$t322 + 2] = chr(($t323 >> 16) & 255); $__astroPHP_M[$t322 + 3] = chr(($t323 >> 24) & 255);
$t324 = $l3 + 92; $t325 = 4294967295; if ($t324 < 0 || $t324 + 8 > $__astroPHP_N) __oob($t324);
__st64($__astroPHP_M, $t324, $t325);
$t326 = $l3 + 88; $t327 = $l5; if ($t326 < 0 || $t326 + 4 > $__astroPHP_N) __oob($t326);
$__astroPHP_M[$t326] = chr($t327 & 255); $__astroPHP_M[$t326 + 1] = chr(($t327 >> 8) & 255); $__astroPHP_M[$t326 + 2] = chr(($t327 >> 16) & 255); $__astroPHP_M[$t326 + 3] = chr(($t327 >> 24) & 255);
$t328 = $l3 + 84; $t329 = 0; if ($t328 < 0 || $t328 + 4 > $__astroPHP_N) __oob($t328);
$__astroPHP_M[$t328] = chr($t329 & 255); $__astroPHP_M[$t328 + 1] = chr(($t329 >> 8) & 255); $__astroPHP_M[$t328 + 2] = chr(($t329 >> 16) & 255); $__astroPHP_M[$t328 + 3] = chr(($t329 >> 24) & 255);
$t330 = $l3 + 76; $t331 = 4; if ($t330 < 0 || $t330 + 8 > $__astroPHP_N) __oob($t330);
__st64($__astroPHP_M, $t330, $t331);
$t332 = $l3 + 72; $t333 = $l5; if ($t332 < 0 || $t332 + 4 > $__astroPHP_N) __oob($t332);
$__astroPHP_M[$t332] = chr($t333 & 255); $__astroPHP_M[$t332 + 1] = chr(($t333 >> 8) & 255); $__astroPHP_M[$t332 + 2] = chr(($t333 >> 16) & 255); $__astroPHP_M[$t332 + 3] = chr(($t333 >> 24) & 255);
$t334 = $l3 + 68; $t335 = 0; if ($t334 < 0 || $t334 + 4 > $__astroPHP_N) __oob($t334);
$__astroPHP_M[$t334] = chr($t335 & 255); $__astroPHP_M[$t334 + 1] = chr(($t335 >> 8) & 255); $__astroPHP_M[$t334 + 2] = chr(($t335 >> 16) & 255); $__astroPHP_M[$t334 + 3] = chr(($t335 >> 24) & 255);
$t336 = $l3 + 60; $t337 = 4; if ($t336 < 0 || $t336 + 8 > $__astroPHP_N) __oob($t336);
__st64($__astroPHP_M, $t336, $t337);
$t338 = $l3 + 48; $t339 = 0; if ($t338 < 0 || $t338 + 4 > $__astroPHP_N) __oob($t338);
$__astroPHP_M[$t338] = chr($t339 & 255); $__astroPHP_M[$t338 + 1] = chr(($t339 >> 8) & 255); $__astroPHP_M[$t338 + 2] = chr(($t339 >> 16) & 255); $__astroPHP_M[$t338 + 3] = chr(($t339 >> 24) & 255);
$t340 = $l3 + 36; $t341 = $l5; if ($t340 < 0 || $t340 + 4 > $__astroPHP_N) __oob($t340);
$__astroPHP_M[$t340] = chr($t341 & 255); $__astroPHP_M[$t340 + 1] = chr(($t341 >> 8) & 255); $__astroPHP_M[$t340 + 2] = chr(($t341 >> 16) & 255); $__astroPHP_M[$t340 + 3] = chr(($t341 >> 24) & 255);
$t342 = $l3 + 32; $t343 = 0; if ($t342 < 0 || $t342 + 4 > $__astroPHP_N) __oob($t342);
$__astroPHP_M[$t342] = chr($t343 & 255); $__astroPHP_M[$t342 + 1] = chr(($t343 >> 8) & 255); $__astroPHP_M[$t342 + 2] = chr(($t343 >> 16) & 255); $__astroPHP_M[$t342 + 3] = chr(($t343 >> 24) & 255);
$t344 = $l3 + 24; $t345 = 4; if ($t344 < 0 || $t344 + 8 > $__astroPHP_N) __oob($t344);
__st64($__astroPHP_M, $t344, $t345);
$t346 = $l3 + 16; $t347 = 1; if ($t346 < 0 || $t346 + 8 > $__astroPHP_N) __oob($t346);
__st64($__astroPHP_M, $t346, $t347);
$t348 = $l3 + 12; $t349 = $l9; if ($t348 < 0 || $t348 + 4 > $__astroPHP_N) __oob($t348);
$__astroPHP_M[$t348] = chr($t349 & 255); $__astroPHP_M[$t348 + 1] = chr(($t349 >> 8) & 255); $__astroPHP_M[$t348 + 2] = chr(($t349 >> 16) & 255); $__astroPHP_M[$t348 + 3] = chr(($t349 >> 24) & 255);
$t350 = $l3 + 8; $t351 = $l7; if ($t350 < 0 || $t350 + 4 > $__astroPHP_N) __oob($t350);
$__astroPHP_M[$t350] = chr($t351 & 255); $__astroPHP_M[$t350 + 1] = chr(($t351 >> 8) & 255); $__astroPHP_M[$t350 + 2] = chr(($t351 >> 16) & 255); $__astroPHP_M[$t350 + 3] = chr(($t351 >> 24) & 255);
$t352 = $l3 + 4; $t353 = $l11; if ($t352 < 0 || $t352 + 4 > $__astroPHP_N) __oob($t352);
$__astroPHP_M[$t352] = chr($t353 & 255); $__astroPHP_M[$t352 + 1] = chr(($t353 >> 8) & 255); $__astroPHP_M[$t352 + 2] = chr(($t353 >> 16) & 255); $__astroPHP_M[$t352 + 3] = chr(($t353 >> 24) & 255);
$t354 = $l3; $t355 = $l4; if ($t354 < 0 || $t354 + 4 > $__astroPHP_N) __oob($t354);
$__astroPHP_M[$t354] = chr($t355 & 255); $__astroPHP_M[$t354 + 1] = chr(($t355 >> 8) & 255); $__astroPHP_M[$t354 + 2] = chr(($t355 >> 16) & 255); $__astroPHP_M[$t354 + 3] = chr(($t355 >> 24) & 255);
do {
do {
$t356 = $l1 + 544; if ($t356 < 0 || $t356 + 4 > $__astroPHP_N) __oob($t356);
$l12 = unpack('V', $__astroPHP_M, $t356)[1];
$t357 = $l12 + 8; if ($t357 < 0 || $t357 + 4 > $__astroPHP_N) __oob($t357);
$l6 = unpack('V', $__astroPHP_M, $t357)[1];
$t358 = $l6 + 16; if ($t358 < 0 || $t358 + 4 > $__astroPHP_N) __oob($t358);
$l8 = unpack('V', $__astroPHP_M, $t358)[1];
$t359 = ($l8 >= 20);
if ($t359) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t360 = $l6; if ($t360 < 0 || $t360 + 4 > $__astroPHP_N) __oob($t360);
$t361 = ($l8 < (unpack('V', $__astroPHP_M, $t360)[1]));
if ($t361) { break 1; }
$t362 = $l6 + 16; $t363 = $l8; if ($t362 < 0 || $t362 + 4 > $__astroPHP_N) __oob($t362);
$__astroPHP_M[$t362] = chr($t363 & 255); $__astroPHP_M[$t362 + 1] = chr(($t363 >> 8) & 255); $__astroPHP_M[$t362 + 2] = chr(($t363 >> 16) & 255); $__astroPHP_M[$t362 + 3] = chr(($t363 >> 24) & 255);
$l5 = $l8;
} while (false);
$l6 = $l5;
$l5 = $l6;
do {
$t364 = $l6;
if ($t364) { break 1; }
$t365 = C1786::f1786($l12, 4, 20);
$l5 = $t365;
} while (false);
$l6 = $l5;
$t366 = ($l6 === 0);
if ($t366) { break 9; }
$t367 = $l6 + 12; $t368 = -4294967290; if ($t367 < 0 || $t367 + 8 > $__astroPHP_N) __oob($t367);
__st64($__astroPHP_M, $t367, $t368);
$t369 = $l6 + 8; $t370 = 1079780; if ($t369 < 0 || $t369 + 4 > $__astroPHP_N) __oob($t369);
$__astroPHP_M[$t369] = chr($t370 & 255); $__astroPHP_M[$t369 + 1] = chr(($t370 >> 8) & 255); $__astroPHP_M[$t369 + 2] = chr(($t370 >> 16) & 255); $__astroPHP_M[$t369 + 3] = chr(($t370 >> 24) & 255);
$t371 = $l6 + 4; $t372 = ($l4 + 7) & 0xFFFFFFFF; if ($t371 < 0 || $t371 + 4 > $__astroPHP_N) __oob($t371);
$__astroPHP_M[$t371] = chr($t372 & 255); $__astroPHP_M[$t371 + 1] = chr(($t372 >> 8) & 255); $__astroPHP_M[$t371 + 2] = chr(($t372 >> 16) & 255); $__astroPHP_M[$t371 + 3] = chr(($t372 >> 24) & 255);
$t373 = $l6; $t374 = ($l4 + 1) & 0xFFFFFFFF; if ($t373 < 0 || $t373 + 4 > $__astroPHP_N) __oob($t373);
$__astroPHP_M[$t373] = chr($t374 & 255); $__astroPHP_M[$t373 + 1] = chr(($t374 >> 8) & 255); $__astroPHP_M[$t373 + 2] = chr(($t374 >> 16) & 255); $__astroPHP_M[$t373 + 3] = chr(($t374 >> 24) & 255);
$t375 = $l1 + 544; if ($t375 < 0 || $t375 + 4 > $__astroPHP_N) __oob($t375);
$l8 = unpack('V', $__astroPHP_M, $t375)[1];
$t376 = $l2 + 236; if ($t376 < 0 || $t376 + 8 > $__astroPHP_N) __oob($t376);
$t377 = $l2 + 152; $t378 = unpack('P', $__astroPHP_M, $t376)[1]; if ($t377 < 0 || $t377 + 8 > $__astroPHP_N) __oob($t377);
__st64($__astroPHP_M, $t377, $t378);
$t379 = $l2 + 228; if ($t379 < 0 || $t379 + 8 > $__astroPHP_N) __oob($t379);
$t380 = $l2 + 144; $t381 = unpack('P', $__astroPHP_M, $t379)[1]; if ($t380 < 0 || $t380 + 8 > $__astroPHP_N) __oob($t380);
__st64($__astroPHP_M, $t380, $t381);
do {
do {
$t382 = $l8 + 8; if ($t382 < 0 || $t382 + 4 > $__astroPHP_N) __oob($t382);
$l12 = unpack('V', $__astroPHP_M, $t382)[1];
$t383 = $l12 + 16; if ($t383 < 0 || $t383 + 4 > $__astroPHP_N) __oob($t383);
$l10 = unpack('V', $__astroPHP_M, $t383)[1];
$t384 = ($l10 >= 40);
if ($t384) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l10 = (($l10 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t385 = $l12; if ($t385 < 0 || $t385 + 4 > $__astroPHP_N) __oob($t385);
$t386 = ($l10 < (unpack('V', $__astroPHP_M, $t385)[1]));
if ($t386) { break 1; }
$t387 = $l12 + 16; $t388 = $l10; if ($t387 < 0 || $t387 + 4 > $__astroPHP_N) __oob($t387);
$__astroPHP_M[$t387] = chr($t388 & 255); $__astroPHP_M[$t387 + 1] = chr(($t388 >> 8) & 255); $__astroPHP_M[$t387 + 2] = chr(($t388 >> 16) & 255); $__astroPHP_M[$t387 + 3] = chr(($t388 >> 24) & 255);
$l5 = $l10;
} while (false);
$l12 = $l5;
$l5 = $l12;
do {
$t389 = $l12;
if ($t389) { break 1; }
$t390 = C1786::f1786($l8, 4, 40);
$l5 = $t390;
} while (false);
$l5 = $l5;
$t391 = ($l5 === 0);
if ($t391) { break 9; }
$t392 = $l5 + 4; $t393 = $l7; if ($t392 < 0 || $t392 + 4 > $__astroPHP_N) __oob($t392);
$__astroPHP_M[$t392] = chr($t393 & 255); $__astroPHP_M[$t392 + 1] = chr(($t393 >> 8) & 255); $__astroPHP_M[$t392 + 2] = chr(($t393 >> 16) & 255); $__astroPHP_M[$t392 + 3] = chr(($t393 >> 24) & 255);
$t394 = $l5; $t395 = $l4; if ($t394 < 0 || $t394 + 4 > $__astroPHP_N) __oob($t394);
$__astroPHP_M[$t394] = chr($t395 & 255); $__astroPHP_M[$t394 + 1] = chr(($t395 >> 8) & 255); $__astroPHP_M[$t394 + 2] = chr(($t395 >> 16) & 255); $__astroPHP_M[$t394 + 3] = chr(($t395 >> 24) & 255);
$t396 = $l5 + 12; $t397 = $l6; if ($t396 < 0 || $t396 + 4 > $__astroPHP_N) __oob($t396);
$__astroPHP_M[$t396] = chr($t397 & 255); $__astroPHP_M[$t396 + 1] = chr(($t397 >> 8) & 255); $__astroPHP_M[$t396 + 2] = chr(($t397 >> 16) & 255); $__astroPHP_M[$t396 + 3] = chr(($t397 >> 24) & 255);
$t398 = $l5 + 8; $t399 = 0; if ($t398 < 0 || $t398 + 1 > $__astroPHP_N) __oob($t398);
$__astroPHP_M[$t398] = chr($t399 & 255);
$t400 = $l5 + 16; $t401 = 0; if ($t400 < 0 || $t400 + 4 > $__astroPHP_N) __oob($t400);
$__astroPHP_M[$t400] = chr($t401 & 255); $__astroPHP_M[$t400 + 1] = chr(($t401 >> 8) & 255); $__astroPHP_M[$t400 + 2] = chr(($t401 >> 16) & 255); $__astroPHP_M[$t400 + 3] = chr(($t401 >> 24) & 255);
$t402 = $l5 + 36; $t403 = 4294967295; if ($t402 < 0 || $t402 + 4 > $__astroPHP_N) __oob($t402);
$__astroPHP_M[$t402] = chr($t403 & 255); $__astroPHP_M[$t402 + 1] = chr(($t403 >> 8) & 255); $__astroPHP_M[$t402 + 2] = chr(($t403 >> 16) & 255); $__astroPHP_M[$t402 + 3] = chr(($t403 >> 24) & 255);
$t404 = $l2 + 144; if ($t404 < 0 || $t404 + 8 > $__astroPHP_N) __oob($t404);
$t405 = $l5 + 20; $t406 = unpack('P', $__astroPHP_M, $t404)[1]; if ($t405 < 0 || $t405 + 8 > $__astroPHP_N) __oob($t405);
__st64($__astroPHP_M, $t405, $t406);
$t407 = $l2 + 152; if ($t407 < 0 || $t407 + 8 > $__astroPHP_N) __oob($t407);
$t408 = $l5 + 28; $t409 = unpack('P', $__astroPHP_M, $t407)[1]; if ($t408 < 0 || $t408 + 8 > $__astroPHP_N) __oob($t408);
__st64($__astroPHP_M, $t408, $t409);
do {
do {
$t410 = $l1 + 544; if ($t410 < 0 || $t410 + 4 > $__astroPHP_N) __oob($t410);
$l12 = unpack('V', $__astroPHP_M, $t410)[1];
$t411 = $l12 + 8; if ($t411 < 0 || $t411 + 4 > $__astroPHP_N) __oob($t411);
$l8 = unpack('V', $__astroPHP_M, $t411)[1];
$t412 = $l8 + 16; if ($t412 < 0 || $t412 + 4 > $__astroPHP_N) __oob($t412);
$l7 = unpack('V', $__astroPHP_M, $t412)[1];
$t413 = ($l7 >= 20);
if ($t413) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t414 = $l8; if ($t414 < 0 || $t414 + 4 > $__astroPHP_N) __oob($t414);
$t415 = ($l7 < (unpack('V', $__astroPHP_M, $t414)[1]));
if ($t415) { break 1; }
$t416 = $l8 + 16; $t417 = $l7; if ($t416 < 0 || $t416 + 4 > $__astroPHP_N) __oob($t416);
$__astroPHP_M[$t416] = chr($t417 & 255); $__astroPHP_M[$t416 + 1] = chr(($t417 >> 8) & 255); $__astroPHP_M[$t416 + 2] = chr(($t417 >> 16) & 255); $__astroPHP_M[$t416 + 3] = chr(($t417 >> 24) & 255);
$l6 = $l7;
} while (false);
$l8 = $l6;
$l6 = $l8;
do {
$t418 = $l8;
if ($t418) { break 1; }
$t419 = C1786::f1786($l12, 4, 20);
$l6 = $t419;
} while (false);
$l6 = $l6;
$t420 = ($l6 === 0);
if ($t420) { break 9; }
$t421 = $l6 + 12; $t422 = -4294967290; if ($t421 < 0 || $t421 + 8 > $__astroPHP_N) __oob($t421);
__st64($__astroPHP_M, $t421, $t422);
$t423 = $l6 + 8; $t424 = 1079780; if ($t423 < 0 || $t423 + 4 > $__astroPHP_N) __oob($t423);
$__astroPHP_M[$t423] = chr($t424 & 255); $__astroPHP_M[$t423 + 1] = chr(($t424 >> 8) & 255); $__astroPHP_M[$t423 + 2] = chr(($t424 >> 16) & 255); $__astroPHP_M[$t423 + 3] = chr(($t424 >> 24) & 255);
$t425 = $l6 + 4; $t426 = ($l11 + 4294967295) & 0xFFFFFFFF; if ($t425 < 0 || $t425 + 4 > $__astroPHP_N) __oob($t425);
$__astroPHP_M[$t425] = chr($t426 & 255); $__astroPHP_M[$t425 + 1] = chr(($t426 >> 8) & 255); $__astroPHP_M[$t425 + 2] = chr(($t426 >> 16) & 255); $__astroPHP_M[$t425 + 3] = chr(($t426 >> 24) & 255);
$t427 = $l6; $t428 = ($l9 + 2) & 0xFFFFFFFF; if ($t427 < 0 || $t427 + 4 > $__astroPHP_N) __oob($t427);
$__astroPHP_M[$t427] = chr($t428 & 255); $__astroPHP_M[$t427 + 1] = chr(($t428 >> 8) & 255); $__astroPHP_M[$t427 + 2] = chr(($t428 >> 16) & 255); $__astroPHP_M[$t427 + 3] = chr(($t428 >> 24) & 255);
do {
do {
$t429 = $l1 + 544; if ($t429 < 0 || $t429 + 4 > $__astroPHP_N) __oob($t429);
$l10 = unpack('V', $__astroPHP_M, $t429)[1];
$t430 = $l10 + 8; if ($t430 < 0 || $t430 + 4 > $__astroPHP_N) __oob($t430);
$l7 = unpack('V', $__astroPHP_M, $t430)[1];
$t431 = $l7 + 16; if ($t431 < 0 || $t431 + 4 > $__astroPHP_N) __oob($t431);
$l12 = unpack('V', $__astroPHP_M, $t431)[1];
$t432 = ($l12 >= 20);
if ($t432) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$l12 = (($l12 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t433 = $l7; if ($t433 < 0 || $t433 + 4 > $__astroPHP_N) __oob($t433);
$t434 = ($l12 < (unpack('V', $__astroPHP_M, $t433)[1]));
if ($t434) { break 1; }
$t435 = $l7 + 16; $t436 = $l12; if ($t435 < 0 || $t435 + 4 > $__astroPHP_N) __oob($t435);
$__astroPHP_M[$t435] = chr($t436 & 255); $__astroPHP_M[$t435 + 1] = chr(($t436 >> 8) & 255); $__astroPHP_M[$t435 + 2] = chr(($t436 >> 16) & 255); $__astroPHP_M[$t435 + 3] = chr(($t436 >> 24) & 255);
$l8 = $l12;
} while (false);
$l7 = $l8;
$l8 = $l7;
do {
$t437 = $l7;
if ($t437) { break 1; }
$t438 = C1786::f1786($l10, 4, 20);
$l8 = $t438;
} while (false);
$l12 = $l8;
$t439 = ($l12 === 0);
if ($t439) { break 9; }
$t440 = $l12 + 16; $t441 = 4294967295; if ($t440 < 0 || $t440 + 4 > $__astroPHP_N) __oob($t440);
$__astroPHP_M[$t440] = chr($t441 & 255); $__astroPHP_M[$t440 + 1] = chr(($t441 >> 8) & 255); $__astroPHP_M[$t440 + 2] = chr(($t441 >> 16) & 255); $__astroPHP_M[$t440 + 3] = chr(($t441 >> 24) & 255);
$t442 = $l12 + 12; $t443 = $l6; if ($t442 < 0 || $t442 + 4 > $__astroPHP_N) __oob($t442);
$__astroPHP_M[$t442] = chr($t443 & 255); $__astroPHP_M[$t442 + 1] = chr(($t443 >> 8) & 255); $__astroPHP_M[$t442 + 2] = chr(($t443 >> 16) & 255); $__astroPHP_M[$t442 + 3] = chr(($t443 >> 24) & 255);
$t444 = $l12 + 8; $t445 = 0; if ($t444 < 0 || $t444 + 1 > $__astroPHP_N) __oob($t444);
$__astroPHP_M[$t444] = chr($t445 & 255);
$t446 = $l12 + 4; $t447 = $l11; if ($t446 < 0 || $t446 + 4 > $__astroPHP_N) __oob($t446);
$__astroPHP_M[$t446] = chr($t447 & 255); $__astroPHP_M[$t446 + 1] = chr(($t447 >> 8) & 255); $__astroPHP_M[$t446 + 2] = chr(($t447 >> 16) & 255); $__astroPHP_M[$t446 + 3] = chr(($t447 >> 24) & 255);
$t448 = $l12; $t449 = $l9; if ($t448 < 0 || $t448 + 4 > $__astroPHP_N) __oob($t448);
$__astroPHP_M[$t448] = chr($t449 & 255); $__astroPHP_M[$t448 + 1] = chr(($t449 >> 8) & 255); $__astroPHP_M[$t448 + 2] = chr(($t449 >> 16) & 255); $__astroPHP_M[$t448 + 3] = chr(($t449 >> 24) & 255);
do {
do {
$t450 = $l1 + 544; if ($t450 < 0 || $t450 + 4 > $__astroPHP_N) __oob($t450);
$l7 = unpack('V', $__astroPHP_M, $t450)[1];
$t451 = $l7 + 8; if ($t451 < 0 || $t451 + 4 > $__astroPHP_N) __oob($t451);
$l6 = unpack('V', $__astroPHP_M, $t451)[1];
$t452 = $l6 + 16; if ($t452 < 0 || $t452 + 4 > $__astroPHP_N) __oob($t452);
$l8 = unpack('V', $__astroPHP_M, $t452)[1];
$t453 = ($l8 >= 8);
if ($t453) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l8 = (($l8 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t454 = $l6; if ($t454 < 0 || $t454 + 4 > $__astroPHP_N) __oob($t454);
$t455 = ($l8 < (unpack('V', $__astroPHP_M, $t454)[1]));
if ($t455) { break 1; }
$t456 = $l6 + 16; $t457 = $l8; if ($t456 < 0 || $t456 + 4 > $__astroPHP_N) __oob($t456);
$__astroPHP_M[$t456] = chr($t457 & 255); $__astroPHP_M[$t456 + 1] = chr(($t457 >> 8) & 255); $__astroPHP_M[$t456 + 2] = chr(($t457 >> 16) & 255); $__astroPHP_M[$t456 + 3] = chr(($t457 >> 24) & 255);
$l1 = $l8;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t458 = $l6;
if ($t458) { break 1; }
$t459 = C1786::f1786($l7, 4, 8);
$l1 = $t459;
} while (false);
$l8 = $l1;
$t460 = ($l8 === 0);
if ($t460) { break 9; }
$t461 = $l8 + 4; $t462 = $l3; if ($t461 < 0 || $t461 + 4 > $__astroPHP_N) __oob($t461);
$__astroPHP_M[$t461] = chr($t462 & 255); $__astroPHP_M[$t461 + 1] = chr(($t462 >> 8) & 255); $__astroPHP_M[$t461 + 2] = chr(($t462 >> 16) & 255); $__astroPHP_M[$t461 + 3] = chr(($t462 >> 24) & 255);
$t463 = $l8; $t464 = 5; if ($t463 < 0 || $t463 + 4 > $__astroPHP_N) __oob($t463);
$__astroPHP_M[$t463] = chr($t464 & 255); $__astroPHP_M[$t463 + 1] = chr(($t464 >> 8) & 255); $__astroPHP_M[$t463 + 2] = chr(($t464 >> 16) & 255); $__astroPHP_M[$t463 + 3] = chr(($t464 >> 24) & 255);
do {
do {
$t465 = $l7 + 8; if ($t465 < 0 || $t465 + 4 > $__astroPHP_N) __oob($t465);
$l3 = unpack('V', $__astroPHP_M, $t465)[1];
$t466 = $l3 + 16; if ($t466 < 0 || $t466 + 4 > $__astroPHP_N) __oob($t466);
$l6 = unpack('V', $__astroPHP_M, $t466)[1];
$t467 = ($l6 >= 36);
if ($t467) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l6 = (($l6 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t468 = $l3; if ($t468 < 0 || $t468 + 4 > $__astroPHP_N) __oob($t468);
$t469 = ($l6 < (unpack('V', $__astroPHP_M, $t468)[1]));
if ($t469) { break 1; }
$t470 = $l3 + 16; $t471 = $l6; if ($t470 < 0 || $t470 + 4 > $__astroPHP_N) __oob($t470);
$__astroPHP_M[$t470] = chr($t471 & 255); $__astroPHP_M[$t470 + 1] = chr(($t471 >> 8) & 255); $__astroPHP_M[$t470 + 2] = chr(($t471 >> 16) & 255); $__astroPHP_M[$t470 + 3] = chr(($t471 >> 24) & 255);
$l1 = $l6;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t472 = $l3;
if ($t472) { break 1; }
$t473 = C1786::f1786($l7, 4, 36);
$l1 = $t473;
} while (false);
$l1 = $l1;
$t474 = ($l1 === 0);
if ($t474) { break 9; }
$l1 = $l1;
$l6 = $l11;
$l3 = $l5;
$l5 = $l8;
$l8 = 1;
$l7 = $l7;
$l9 = $l12;
break 8;
} while (false);
do {
do {
$t475 = $l1 + 544; if ($t475 < 0 || $t475 + 4 > $__astroPHP_N) __oob($t475);
$l8 = unpack('V', $__astroPHP_M, $t475)[1];
$t476 = $l8 + 8; if ($t476 < 0 || $t476 + 4 > $__astroPHP_N) __oob($t476);
$l5 = unpack('V', $__astroPHP_M, $t476)[1];
$t477 = $l5 + 16; if ($t477 < 0 || $t477 + 4 > $__astroPHP_N) __oob($t477);
$l6 = unpack('V', $__astroPHP_M, $t477)[1];
$t478 = ($l6 >= 20);
if ($t478) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l6 = (($l6 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t479 = $l5; if ($t479 < 0 || $t479 + 4 > $__astroPHP_N) __oob($t479);
$t480 = ($l6 < (unpack('V', $__astroPHP_M, $t479)[1]));
if ($t480) { break 1; }
$t481 = $l5 + 16; $t482 = $l6; if ($t481 < 0 || $t481 + 4 > $__astroPHP_N) __oob($t481);
$__astroPHP_M[$t481] = chr($t482 & 255); $__astroPHP_M[$t481 + 1] = chr(($t482 >> 8) & 255); $__astroPHP_M[$t481 + 2] = chr(($t482 >> 16) & 255); $__astroPHP_M[$t481 + 3] = chr(($t482 >> 24) & 255);
$l3 = $l6;
} while (false);
$l5 = $l3;
$l3 = $l5;
do {
$t483 = $l5;
if ($t483) { break 1; }
$t484 = C1786::f1786($l8, 4, 20);
$l3 = $t484;
} while (false);
$l5 = $l3;
$t485 = ($l5 === 0);
if ($t485) { break 8; }
$t486 = $l5 + 12; $t487 = -4294967290; if ($t486 < 0 || $t486 + 8 > $__astroPHP_N) __oob($t486);
__st64($__astroPHP_M, $t486, $t487);
$t488 = $l5 + 8; $t489 = 1079780; if ($t488 < 0 || $t488 + 4 > $__astroPHP_N) __oob($t488);
$__astroPHP_M[$t488] = chr($t489 & 255); $__astroPHP_M[$t488 + 1] = chr(($t489 >> 8) & 255); $__astroPHP_M[$t488 + 2] = chr(($t489 >> 16) & 255); $__astroPHP_M[$t488 + 3] = chr(($t489 >> 24) & 255);
$t490 = $l5 + 4; $t491 = ($l4 + 7) & 0xFFFFFFFF; if ($t490 < 0 || $t490 + 4 > $__astroPHP_N) __oob($t490);
$__astroPHP_M[$t490] = chr($t491 & 255); $__astroPHP_M[$t490 + 1] = chr(($t491 >> 8) & 255); $__astroPHP_M[$t490 + 2] = chr(($t491 >> 16) & 255); $__astroPHP_M[$t490 + 3] = chr(($t491 >> 24) & 255);
$t492 = $l5; $t493 = ($l4 + 1) & 0xFFFFFFFF; if ($t492 < 0 || $t492 + 4 > $__astroPHP_N) __oob($t492);
$__astroPHP_M[$t492] = chr($t493 & 255); $__astroPHP_M[$t492 + 1] = chr(($t493 >> 8) & 255); $__astroPHP_M[$t492 + 2] = chr(($t493 >> 16) & 255); $__astroPHP_M[$t492 + 3] = chr(($t493 >> 24) & 255);
$t494 = $l1 + 544; if ($t494 < 0 || $t494 + 4 > $__astroPHP_N) __oob($t494);
$l6 = unpack('V', $__astroPHP_M, $t494)[1];
$t495 = $l2 + 236; if ($t495 < 0 || $t495 + 8 > $__astroPHP_N) __oob($t495);
$t496 = $l2 + 152; $t497 = unpack('P', $__astroPHP_M, $t495)[1]; if ($t496 < 0 || $t496 + 8 > $__astroPHP_N) __oob($t496);
__st64($__astroPHP_M, $t496, $t497);
$t498 = $l2 + 228; if ($t498 < 0 || $t498 + 8 > $__astroPHP_N) __oob($t498);
$t499 = $l2 + 144; $t500 = unpack('P', $__astroPHP_M, $t498)[1]; if ($t499 < 0 || $t499 + 8 > $__astroPHP_N) __oob($t499);
__st64($__astroPHP_M, $t499, $t500);
do {
do {
$t501 = $l6 + 8; if ($t501 < 0 || $t501 + 4 > $__astroPHP_N) __oob($t501);
$l8 = unpack('V', $__astroPHP_M, $t501)[1];
$t502 = $l8 + 16; if ($t502 < 0 || $t502 + 4 > $__astroPHP_N) __oob($t502);
$l12 = unpack('V', $__astroPHP_M, $t502)[1];
$t503 = ($l12 >= 40);
if ($t503) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l12 = (($l12 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t504 = $l8; if ($t504 < 0 || $t504 + 4 > $__astroPHP_N) __oob($t504);
$t505 = ($l12 < (unpack('V', $__astroPHP_M, $t504)[1]));
if ($t505) { break 1; }
$t506 = $l8 + 16; $t507 = $l12; if ($t506 < 0 || $t506 + 4 > $__astroPHP_N) __oob($t506);
$__astroPHP_M[$t506] = chr($t507 & 255); $__astroPHP_M[$t506 + 1] = chr(($t507 >> 8) & 255); $__astroPHP_M[$t506 + 2] = chr(($t507 >> 16) & 255); $__astroPHP_M[$t506 + 3] = chr(($t507 >> 24) & 255);
$l3 = $l12;
} while (false);
$l8 = $l3;
$l3 = $l8;
do {
$t508 = $l8;
if ($t508) { break 1; }
$t509 = C1786::f1786($l6, 4, 40);
$l3 = $t509;
} while (false);
$l3 = $l3;
$t510 = ($l3 === 0);
if ($t510) { break 8; }
$t511 = $l3 + 4; $t512 = $l7; if ($t511 < 0 || $t511 + 4 > $__astroPHP_N) __oob($t511);
$__astroPHP_M[$t511] = chr($t512 & 255); $__astroPHP_M[$t511 + 1] = chr(($t512 >> 8) & 255); $__astroPHP_M[$t511 + 2] = chr(($t512 >> 16) & 255); $__astroPHP_M[$t511 + 3] = chr(($t512 >> 24) & 255);
$t513 = $l3; $t514 = $l4; if ($t513 < 0 || $t513 + 4 > $__astroPHP_N) __oob($t513);
$__astroPHP_M[$t513] = chr($t514 & 255); $__astroPHP_M[$t513 + 1] = chr(($t514 >> 8) & 255); $__astroPHP_M[$t513 + 2] = chr(($t514 >> 16) & 255); $__astroPHP_M[$t513 + 3] = chr(($t514 >> 24) & 255);
$t515 = $l3 + 12; $t516 = $l5; if ($t515 < 0 || $t515 + 4 > $__astroPHP_N) __oob($t515);
$__astroPHP_M[$t515] = chr($t516 & 255); $__astroPHP_M[$t515 + 1] = chr(($t516 >> 8) & 255); $__astroPHP_M[$t515 + 2] = chr(($t516 >> 16) & 255); $__astroPHP_M[$t515 + 3] = chr(($t516 >> 24) & 255);
$t517 = $l3 + 8; $t518 = 0; if ($t517 < 0 || $t517 + 1 > $__astroPHP_N) __oob($t517);
$__astroPHP_M[$t517] = chr($t518 & 255);
$t519 = $l3 + 16; $t520 = 0; if ($t519 < 0 || $t519 + 4 > $__astroPHP_N) __oob($t519);
$__astroPHP_M[$t519] = chr($t520 & 255); $__astroPHP_M[$t519 + 1] = chr(($t520 >> 8) & 255); $__astroPHP_M[$t519 + 2] = chr(($t520 >> 16) & 255); $__astroPHP_M[$t519 + 3] = chr(($t520 >> 24) & 255);
$t521 = $l3 + 36; $t522 = 4294967295; if ($t521 < 0 || $t521 + 4 > $__astroPHP_N) __oob($t521);
$__astroPHP_M[$t521] = chr($t522 & 255); $__astroPHP_M[$t521 + 1] = chr(($t522 >> 8) & 255); $__astroPHP_M[$t521 + 2] = chr(($t522 >> 16) & 255); $__astroPHP_M[$t521 + 3] = chr(($t522 >> 24) & 255);
$t523 = $l2 + 144; if ($t523 < 0 || $t523 + 8 > $__astroPHP_N) __oob($t523);
$t524 = $l3 + 20; $t525 = unpack('P', $__astroPHP_M, $t523)[1]; if ($t524 < 0 || $t524 + 8 > $__astroPHP_N) __oob($t524);
__st64($__astroPHP_M, $t524, $t525);
$t526 = $l2 + 152; if ($t526 < 0 || $t526 + 8 > $__astroPHP_N) __oob($t526);
$t527 = $l3 + 28; $t528 = unpack('P', $__astroPHP_M, $t526)[1]; if ($t527 < 0 || $t527 + 8 > $__astroPHP_N) __oob($t527);
__st64($__astroPHP_M, $t527, $t528);
do {
do {
$t529 = $l1 + 544; if ($t529 < 0 || $t529 + 4 > $__astroPHP_N) __oob($t529);
$l12 = unpack('V', $__astroPHP_M, $t529)[1];
$t530 = $l12 + 8; if ($t530 < 0 || $t530 + 4 > $__astroPHP_N) __oob($t530);
$l6 = unpack('V', $__astroPHP_M, $t530)[1];
$t531 = $l6 + 16; if ($t531 < 0 || $t531 + 4 > $__astroPHP_N) __oob($t531);
$l8 = unpack('V', $__astroPHP_M, $t531)[1];
$t532 = ($l8 >= 20);
if ($t532) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t533 = $l6; if ($t533 < 0 || $t533 + 4 > $__astroPHP_N) __oob($t533);
$t534 = ($l8 < (unpack('V', $__astroPHP_M, $t533)[1]));
if ($t534) { break 1; }
$t535 = $l6 + 16; $t536 = $l8; if ($t535 < 0 || $t535 + 4 > $__astroPHP_N) __oob($t535);
$__astroPHP_M[$t535] = chr($t536 & 255); $__astroPHP_M[$t535 + 1] = chr(($t536 >> 8) & 255); $__astroPHP_M[$t535 + 2] = chr(($t536 >> 16) & 255); $__astroPHP_M[$t535 + 3] = chr(($t536 >> 24) & 255);
$l5 = $l8;
} while (false);
$l6 = $l5;
$l5 = $l6;
do {
$t537 = $l6;
if ($t537) { break 1; }
$t538 = C1786::f1786($l12, 4, 20);
$l5 = $t538;
} while (false);
$l5 = $l5;
$t539 = ($l5 === 0);
if ($t539) { break 8; }
$t540 = $l5 + 12; $t541 = -4294967290; if ($t540 < 0 || $t540 + 8 > $__astroPHP_N) __oob($t540);
__st64($__astroPHP_M, $t540, $t541);
$t542 = $l5 + 8; $t543 = 1079780; if ($t542 < 0 || $t542 + 4 > $__astroPHP_N) __oob($t542);
$__astroPHP_M[$t542] = chr($t543 & 255); $__astroPHP_M[$t542 + 1] = chr(($t543 >> 8) & 255); $__astroPHP_M[$t542 + 2] = chr(($t543 >> 16) & 255); $__astroPHP_M[$t542 + 3] = chr(($t543 >> 24) & 255);
$t544 = $l5 + 4; $t545 = ($l11 + 4294967295) & 0xFFFFFFFF; if ($t544 < 0 || $t544 + 4 > $__astroPHP_N) __oob($t544);
$__astroPHP_M[$t544] = chr($t545 & 255); $__astroPHP_M[$t544 + 1] = chr(($t545 >> 8) & 255); $__astroPHP_M[$t544 + 2] = chr(($t545 >> 16) & 255); $__astroPHP_M[$t544 + 3] = chr(($t545 >> 24) & 255);
$t546 = $l5; $t547 = ($l9 + 2) & 0xFFFFFFFF; if ($t546 < 0 || $t546 + 4 > $__astroPHP_N) __oob($t546);
$__astroPHP_M[$t546] = chr($t547 & 255); $__astroPHP_M[$t546 + 1] = chr(($t547 >> 8) & 255); $__astroPHP_M[$t546 + 2] = chr(($t547 >> 16) & 255); $__astroPHP_M[$t546 + 3] = chr(($t547 >> 24) & 255);
do {
do {
$t548 = $l1 + 544; if ($t548 < 0 || $t548 + 4 > $__astroPHP_N) __oob($t548);
$l10 = unpack('V', $__astroPHP_M, $t548)[1];
$t549 = $l10 + 8; if ($t549 < 0 || $t549 + 4 > $__astroPHP_N) __oob($t549);
$l8 = unpack('V', $__astroPHP_M, $t549)[1];
$t550 = $l8 + 16; if ($t550 < 0 || $t550 + 4 > $__astroPHP_N) __oob($t550);
$l12 = unpack('V', $__astroPHP_M, $t550)[1];
$t551 = ($l12 >= 20);
if ($t551) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l12 = (($l12 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t552 = $l8; if ($t552 < 0 || $t552 + 4 > $__astroPHP_N) __oob($t552);
$t553 = ($l12 < (unpack('V', $__astroPHP_M, $t552)[1]));
if ($t553) { break 1; }
$t554 = $l8 + 16; $t555 = $l12; if ($t554 < 0 || $t554 + 4 > $__astroPHP_N) __oob($t554);
$__astroPHP_M[$t554] = chr($t555 & 255); $__astroPHP_M[$t554 + 1] = chr(($t555 >> 8) & 255); $__astroPHP_M[$t554 + 2] = chr(($t555 >> 16) & 255); $__astroPHP_M[$t554 + 3] = chr(($t555 >> 24) & 255);
$l6 = $l12;
} while (false);
$l8 = $l6;
$l6 = $l8;
do {
$t556 = $l8;
if ($t556) { break 1; }
$t557 = C1786::f1786($l10, 4, 20);
$l6 = $t557;
} while (false);
$l12 = $l6;
$t558 = ($l12 === 0);
if ($t558) { break 8; }
$t559 = $l12 + 16; $t560 = 4294967295; if ($t559 < 0 || $t559 + 4 > $__astroPHP_N) __oob($t559);
$__astroPHP_M[$t559] = chr($t560 & 255); $__astroPHP_M[$t559 + 1] = chr(($t560 >> 8) & 255); $__astroPHP_M[$t559 + 2] = chr(($t560 >> 16) & 255); $__astroPHP_M[$t559 + 3] = chr(($t560 >> 24) & 255);
$t561 = $l12 + 12; $t562 = $l5; if ($t561 < 0 || $t561 + 4 > $__astroPHP_N) __oob($t561);
$__astroPHP_M[$t561] = chr($t562 & 255); $__astroPHP_M[$t561 + 1] = chr(($t562 >> 8) & 255); $__astroPHP_M[$t561 + 2] = chr(($t562 >> 16) & 255); $__astroPHP_M[$t561 + 3] = chr(($t562 >> 24) & 255);
$t563 = $l12 + 8; $t564 = 0; if ($t563 < 0 || $t563 + 1 > $__astroPHP_N) __oob($t563);
$__astroPHP_M[$t563] = chr($t564 & 255);
$t565 = $l12 + 4; $t566 = $l11; if ($t565 < 0 || $t565 + 4 > $__astroPHP_N) __oob($t565);
$__astroPHP_M[$t565] = chr($t566 & 255); $__astroPHP_M[$t565 + 1] = chr(($t566 >> 8) & 255); $__astroPHP_M[$t565 + 2] = chr(($t566 >> 16) & 255); $__astroPHP_M[$t565 + 3] = chr(($t566 >> 24) & 255);
$t567 = $l12; $t568 = $l9; if ($t567 < 0 || $t567 + 4 > $__astroPHP_N) __oob($t567);
$__astroPHP_M[$t567] = chr($t568 & 255); $__astroPHP_M[$t567 + 1] = chr(($t568 >> 8) & 255); $__astroPHP_M[$t567 + 2] = chr(($t568 >> 16) & 255); $__astroPHP_M[$t567 + 3] = chr(($t568 >> 24) & 255);
$t569 = $l1 + 308; if ($t569 < 0 || $t569 + 4 > $__astroPHP_N) __oob($t569);
$l5 = unpack('V', $__astroPHP_M, $t569)[1];
$t570 = $l1 + 304; if ($t570 < 0 || $t570 + 4 > $__astroPHP_N) __oob($t570);
$l6 = unpack('V', $__astroPHP_M, $t570)[1];
$t571 = ($l7 > $l9);
if ($t571) { break 9; }
$t572 = ($l9 > $l5);
if ($t572) { break 9; }
$t573 = ($l7 === $l5);
if ($t573) { break 6; }
$t574 = ($l7 === 0);
if ($t574) { break 5; }
$t575 = (($l6 + $l7) & 0xFFFFFFFF); if ($t575 < 0 || $t575 + 1 > $__astroPHP_N) __oob($t575);
$t576 = (__s32((__s8_32(ord($__astroPHP_M[$t575])))) > __s32(4294967231));
if ($t576) { break 5; }
break 9;
} while (false);
C1898::f1898($l5, $l3, $l9, $l3, 1079796);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t577 = $l1 + 544; if ($t577 < 0 || $t577 + 4 > $__astroPHP_N) __oob($t577);
$l7 = unpack('V', $__astroPHP_M, $t577)[1];
$t578 = $l7 + 8; if ($t578 < 0 || $t578 + 4 > $__astroPHP_N) __oob($t578);
$l5 = unpack('V', $__astroPHP_M, $t578)[1];
$t579 = $l5 + 16; if ($t579 < 0 || $t579 + 4 > $__astroPHP_N) __oob($t579);
$l8 = unpack('V', $__astroPHP_M, $t579)[1];
$t580 = ($l8 >= 20);
if ($t580) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t581 = $l5; if ($t581 < 0 || $t581 + 4 > $__astroPHP_N) __oob($t581);
$t582 = ($l8 < (unpack('V', $__astroPHP_M, $t581)[1]));
if ($t582) { break 1; }
$t583 = $l5 + 16; $t584 = $l8; if ($t583 < 0 || $t583 + 4 > $__astroPHP_N) __oob($t583);
$__astroPHP_M[$t583] = chr($t584 & 255); $__astroPHP_M[$t583 + 1] = chr(($t584 >> 8) & 255); $__astroPHP_M[$t583 + 2] = chr(($t584 >> 16) & 255); $__astroPHP_M[$t583 + 3] = chr(($t584 >> 24) & 255);
$l3 = $l8;
} while (false);
$l5 = $l3;
$l3 = $l5;
do {
$t585 = $l5;
if ($t585) { break 1; }
$t586 = C1786::f1786($l7, 4, 20);
$l3 = $t586;
} while (false);
$l5 = $l3;
$t587 = ($l5 === 0);
if ($t587) { break 6; }
$t588 = $l5 + 12; $t589 = -4294967290; if ($t588 < 0 || $t588 + 8 > $__astroPHP_N) __oob($t588);
__st64($__astroPHP_M, $t588, $t589);
$t590 = $l5 + 8; $t591 = 1079780; if ($t590 < 0 || $t590 + 4 > $__astroPHP_N) __oob($t590);
$__astroPHP_M[$t590] = chr($t591 & 255); $__astroPHP_M[$t590 + 1] = chr(($t591 >> 8) & 255); $__astroPHP_M[$t590 + 2] = chr(($t591 >> 16) & 255); $__astroPHP_M[$t590 + 3] = chr(($t591 >> 24) & 255);
$t592 = $l5 + 4; $t593 = ($l4 + 7) & 0xFFFFFFFF; if ($t592 < 0 || $t592 + 4 > $__astroPHP_N) __oob($t592);
$__astroPHP_M[$t592] = chr($t593 & 255); $__astroPHP_M[$t592 + 1] = chr(($t593 >> 8) & 255); $__astroPHP_M[$t592 + 2] = chr(($t593 >> 16) & 255); $__astroPHP_M[$t592 + 3] = chr(($t593 >> 24) & 255);
$t594 = $l5; $t595 = ($l4 + 1) & 0xFFFFFFFF; if ($t594 < 0 || $t594 + 4 > $__astroPHP_N) __oob($t594);
$__astroPHP_M[$t594] = chr($t595 & 255); $__astroPHP_M[$t594 + 1] = chr(($t595 >> 8) & 255); $__astroPHP_M[$t594 + 2] = chr(($t595 >> 16) & 255); $__astroPHP_M[$t594 + 3] = chr(($t595 >> 24) & 255);
$t596 = $l1 + 544; if ($t596 < 0 || $t596 + 4 > $__astroPHP_N) __oob($t596);
$l8 = unpack('V', $__astroPHP_M, $t596)[1];
$t597 = $l2 + 236; if ($t597 < 0 || $t597 + 8 > $__astroPHP_N) __oob($t597);
$t598 = $l2 + 152; $t599 = unpack('P', $__astroPHP_M, $t597)[1]; if ($t598 < 0 || $t598 + 8 > $__astroPHP_N) __oob($t598);
__st64($__astroPHP_M, $t598, $t599);
$t600 = $l2 + 228; if ($t600 < 0 || $t600 + 8 > $__astroPHP_N) __oob($t600);
$t601 = $l2 + 144; $t602 = unpack('P', $__astroPHP_M, $t600)[1]; if ($t601 < 0 || $t601 + 8 > $__astroPHP_N) __oob($t601);
__st64($__astroPHP_M, $t601, $t602);
do {
do {
$t603 = $l8 + 8; if ($t603 < 0 || $t603 + 4 > $__astroPHP_N) __oob($t603);
$l7 = unpack('V', $__astroPHP_M, $t603)[1];
$t604 = $l7 + 16; if ($t604 < 0 || $t604 + 4 > $__astroPHP_N) __oob($t604);
$l9 = unpack('V', $__astroPHP_M, $t604)[1];
$t605 = ($l9 >= 40);
if ($t605) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l9 = (($l9 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t606 = $l7; if ($t606 < 0 || $t606 + 4 > $__astroPHP_N) __oob($t606);
$t607 = ($l9 < (unpack('V', $__astroPHP_M, $t606)[1]));
if ($t607) { break 1; }
$t608 = $l7 + 16; $t609 = $l9; if ($t608 < 0 || $t608 + 4 > $__astroPHP_N) __oob($t608);
$__astroPHP_M[$t608] = chr($t609 & 255); $__astroPHP_M[$t608 + 1] = chr(($t609 >> 8) & 255); $__astroPHP_M[$t608 + 2] = chr(($t609 >> 16) & 255); $__astroPHP_M[$t608 + 3] = chr(($t609 >> 24) & 255);
$l3 = $l9;
} while (false);
$l7 = $l3;
$l3 = $l7;
do {
$t610 = $l7;
if ($t610) { break 1; }
$t611 = C1786::f1786($l8, 4, 40);
$l3 = $t611;
} while (false);
$l3 = $l3;
$t612 = ($l3 === 0);
if ($t612) { break 6; }
$t613 = $l3 + 4; $t614 = $l6; if ($t613 < 0 || $t613 + 4 > $__astroPHP_N) __oob($t613);
$__astroPHP_M[$t613] = chr($t614 & 255); $__astroPHP_M[$t613 + 1] = chr(($t614 >> 8) & 255); $__astroPHP_M[$t613 + 2] = chr(($t614 >> 16) & 255); $__astroPHP_M[$t613 + 3] = chr(($t614 >> 24) & 255);
$t615 = $l3; $t616 = $l4; if ($t615 < 0 || $t615 + 4 > $__astroPHP_N) __oob($t615);
$__astroPHP_M[$t615] = chr($t616 & 255); $__astroPHP_M[$t615 + 1] = chr(($t616 >> 8) & 255); $__astroPHP_M[$t615 + 2] = chr(($t616 >> 16) & 255); $__astroPHP_M[$t615 + 3] = chr(($t616 >> 24) & 255);
$t617 = $l3 + 12; $t618 = $l5; if ($t617 < 0 || $t617 + 4 > $__astroPHP_N) __oob($t617);
$__astroPHP_M[$t617] = chr($t618 & 255); $__astroPHP_M[$t617 + 1] = chr(($t618 >> 8) & 255); $__astroPHP_M[$t617 + 2] = chr(($t618 >> 16) & 255); $__astroPHP_M[$t617 + 3] = chr(($t618 >> 24) & 255);
$t619 = $l3 + 8; $t620 = 0; if ($t619 < 0 || $t619 + 1 > $__astroPHP_N) __oob($t619);
$__astroPHP_M[$t619] = chr($t620 & 255);
$t621 = $l3 + 16; $t622 = 0; if ($t621 < 0 || $t621 + 4 > $__astroPHP_N) __oob($t621);
$__astroPHP_M[$t621] = chr($t622 & 255); $__astroPHP_M[$t621 + 1] = chr(($t622 >> 8) & 255); $__astroPHP_M[$t621 + 2] = chr(($t622 >> 16) & 255); $__astroPHP_M[$t621 + 3] = chr(($t622 >> 24) & 255);
$t623 = $l3 + 36; $t624 = 4294967295; if ($t623 < 0 || $t623 + 4 > $__astroPHP_N) __oob($t623);
$__astroPHP_M[$t623] = chr($t624 & 255); $__astroPHP_M[$t623 + 1] = chr(($t624 >> 8) & 255); $__astroPHP_M[$t623 + 2] = chr(($t624 >> 16) & 255); $__astroPHP_M[$t623 + 3] = chr(($t624 >> 24) & 255);
$t625 = $l2 + 144; if ($t625 < 0 || $t625 + 8 > $__astroPHP_N) __oob($t625);
$t626 = $l3 + 20; $t627 = unpack('P', $__astroPHP_M, $t625)[1]; if ($t626 < 0 || $t626 + 8 > $__astroPHP_N) __oob($t626);
__st64($__astroPHP_M, $t626, $t627);
$t628 = $l2 + 152; if ($t628 < 0 || $t628 + 8 > $__astroPHP_N) __oob($t628);
$t629 = $l3 + 28; $t630 = unpack('P', $__astroPHP_M, $t628)[1]; if ($t629 < 0 || $t629 + 8 > $__astroPHP_N) __oob($t629);
__st64($__astroPHP_M, $t629, $t630);
do {
do {
$t631 = $l1 + 544; if ($t631 < 0 || $t631 + 4 > $__astroPHP_N) __oob($t631);
$l7 = unpack('V', $__astroPHP_M, $t631)[1];
$t632 = $l7 + 8; if ($t632 < 0 || $t632 + 4 > $__astroPHP_N) __oob($t632);
$l5 = unpack('V', $__astroPHP_M, $t632)[1];
$t633 = $l5 + 16; if ($t633 < 0 || $t633 + 4 > $__astroPHP_N) __oob($t633);
$l8 = unpack('V', $__astroPHP_M, $t633)[1];
$t634 = ($l8 >= 36);
if ($t634) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l8 = (($l8 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t635 = $l5; if ($t635 < 0 || $t635 + 4 > $__astroPHP_N) __oob($t635);
$t636 = ($l8 < (unpack('V', $__astroPHP_M, $t635)[1]));
if ($t636) { break 1; }
$t637 = $l5 + 16; $t638 = $l8; if ($t637 < 0 || $t637 + 4 > $__astroPHP_N) __oob($t637);
$__astroPHP_M[$t637] = chr($t638 & 255); $__astroPHP_M[$t637 + 1] = chr(($t638 >> 8) & 255); $__astroPHP_M[$t637 + 2] = chr(($t638 >> 16) & 255); $__astroPHP_M[$t637 + 3] = chr(($t638 >> 24) & 255);
$l1 = $l8;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t639 = $l5;
if ($t639) { break 1; }
$t640 = C1786::f1786($l7, 4, 36);
$l1 = $t640;
} while (false);
$l1 = $l1;
$t641 = ($l1 === 0);
if ($t641) { break 6; }
$l1 = $l1;
$l6 = $l6;
$l3 = $l3;
$l5 = 4;
$l8 = 0;
$l7 = $l7;
$l9 = 0;
break 5;
} while (false);
$l3 = 0;
$l12 = (($l12 + 4294967192) & 0xFFFFFFFF) & 4294967292;
$t642 = $l8; if ($t642 < 0 || $t642 + 4 > $__astroPHP_N) __oob($t642);
$t643 = ($l12 < (unpack('V', $__astroPHP_M, $t642)[1]));
if ($t643) { break 1; }
$t644 = $l8 + 16; $t645 = $l12; if ($t644 < 0 || $t644 + 4 > $__astroPHP_N) __oob($t644);
$__astroPHP_M[$t644] = chr($t645 & 255); $__astroPHP_M[$t644 + 1] = chr(($t645 >> 8) & 255); $__astroPHP_M[$t644 + 2] = chr(($t645 >> 16) & 255); $__astroPHP_M[$t644 + 3] = chr(($t645 >> 24) & 255);
$l3 = $l12;
} while (false);
$l8 = $l3;
$l3 = $l8;
do {
$t646 = $l8;
if ($t646) { break 1; }
$t647 = C1786::f1786($l5, 4, 104);
$l3 = $t647;
} while (false);
$l3 = $l3;
$t648 = ($l3 === 0);
if ($t648) { break 4; }
$t649 = $l3 + 100; $t650 = $l7; if ($t649 < 0 || $t649 + 4 > $__astroPHP_N) __oob($t649);
$__astroPHP_M[$t649] = chr($t650 & 255); $__astroPHP_M[$t649 + 1] = chr(($t650 >> 8) & 255); $__astroPHP_M[$t649 + 2] = chr(($t650 >> 16) & 255); $__astroPHP_M[$t649 + 3] = chr(($t650 >> 24) & 255);
$t651 = $l3 + 92; $t652 = 4294967295; if ($t651 < 0 || $t651 + 8 > $__astroPHP_N) __oob($t651);
__st64($__astroPHP_M, $t651, $t652);
$t653 = $l3 + 88; $t654 = $l5; if ($t653 < 0 || $t653 + 4 > $__astroPHP_N) __oob($t653);
$__astroPHP_M[$t653] = chr($t654 & 255); $__astroPHP_M[$t653 + 1] = chr(($t654 >> 8) & 255); $__astroPHP_M[$t653 + 2] = chr(($t654 >> 16) & 255); $__astroPHP_M[$t653 + 3] = chr(($t654 >> 24) & 255);
$t655 = $l3 + 84; $t656 = 0; if ($t655 < 0 || $t655 + 4 > $__astroPHP_N) __oob($t655);
$__astroPHP_M[$t655] = chr($t656 & 255); $__astroPHP_M[$t655 + 1] = chr(($t656 >> 8) & 255); $__astroPHP_M[$t655 + 2] = chr(($t656 >> 16) & 255); $__astroPHP_M[$t655 + 3] = chr(($t656 >> 24) & 255);
$t657 = $l3 + 76; $t658 = 4; if ($t657 < 0 || $t657 + 8 > $__astroPHP_N) __oob($t657);
__st64($__astroPHP_M, $t657, $t658);
$t659 = $l3 + 72; $t660 = $l5; if ($t659 < 0 || $t659 + 4 > $__astroPHP_N) __oob($t659);
$__astroPHP_M[$t659] = chr($t660 & 255); $__astroPHP_M[$t659 + 1] = chr(($t660 >> 8) & 255); $__astroPHP_M[$t659 + 2] = chr(($t660 >> 16) & 255); $__astroPHP_M[$t659 + 3] = chr(($t660 >> 24) & 255);
$t661 = $l3 + 68; $t662 = 0; if ($t661 < 0 || $t661 + 4 > $__astroPHP_N) __oob($t661);
$__astroPHP_M[$t661] = chr($t662 & 255); $__astroPHP_M[$t661 + 1] = chr(($t662 >> 8) & 255); $__astroPHP_M[$t661 + 2] = chr(($t662 >> 16) & 255); $__astroPHP_M[$t661 + 3] = chr(($t662 >> 24) & 255);
$t663 = $l3 + 60; $t664 = 4; if ($t663 < 0 || $t663 + 8 > $__astroPHP_N) __oob($t663);
__st64($__astroPHP_M, $t663, $t664);
$t665 = $l3 + 48; $t666 = 0; if ($t665 < 0 || $t665 + 4 > $__astroPHP_N) __oob($t665);
$__astroPHP_M[$t665] = chr($t666 & 255); $__astroPHP_M[$t665 + 1] = chr(($t666 >> 8) & 255); $__astroPHP_M[$t665 + 2] = chr(($t666 >> 16) & 255); $__astroPHP_M[$t665 + 3] = chr(($t666 >> 24) & 255);
$t667 = $l3 + 36; $t668 = $l5; if ($t667 < 0 || $t667 + 4 > $__astroPHP_N) __oob($t667);
$__astroPHP_M[$t667] = chr($t668 & 255); $__astroPHP_M[$t667 + 1] = chr(($t668 >> 8) & 255); $__astroPHP_M[$t667 + 2] = chr(($t668 >> 16) & 255); $__astroPHP_M[$t667 + 3] = chr(($t668 >> 24) & 255);
$t669 = $l3 + 32; $t670 = 0; if ($t669 < 0 || $t669 + 4 > $__astroPHP_N) __oob($t669);
$__astroPHP_M[$t669] = chr($t670 & 255); $__astroPHP_M[$t669 + 1] = chr(($t670 >> 8) & 255); $__astroPHP_M[$t669 + 2] = chr(($t670 >> 16) & 255); $__astroPHP_M[$t669 + 3] = chr(($t670 >> 24) & 255);
$t671 = $l3 + 24; $t672 = 4; if ($t671 < 0 || $t671 + 8 > $__astroPHP_N) __oob($t671);
__st64($__astroPHP_M, $t671, $t672);
$t673 = $l3 + 16; $t674 = 1; if ($t673 < 0 || $t673 + 8 > $__astroPHP_N) __oob($t673);
__st64($__astroPHP_M, $t673, $t674);
$t675 = $l3 + 12; $t676 = $l9; if ($t675 < 0 || $t675 + 4 > $__astroPHP_N) __oob($t675);
$__astroPHP_M[$t675] = chr($t676 & 255); $__astroPHP_M[$t675 + 1] = chr(($t676 >> 8) & 255); $__astroPHP_M[$t675 + 2] = chr(($t676 >> 16) & 255); $__astroPHP_M[$t675 + 3] = chr(($t676 >> 24) & 255);
$t677 = $l3 + 8; $t678 = $l11; if ($t677 < 0 || $t677 + 4 > $__astroPHP_N) __oob($t677);
$__astroPHP_M[$t677] = chr($t678 & 255); $__astroPHP_M[$t677 + 1] = chr(($t678 >> 8) & 255); $__astroPHP_M[$t677 + 2] = chr(($t678 >> 16) & 255); $__astroPHP_M[$t677 + 3] = chr(($t678 >> 24) & 255);
$t679 = $l3 + 4; $t680 = $l6; if ($t679 < 0 || $t679 + 4 > $__astroPHP_N) __oob($t679);
$__astroPHP_M[$t679] = chr($t680 & 255); $__astroPHP_M[$t679 + 1] = chr(($t680 >> 8) & 255); $__astroPHP_M[$t679 + 2] = chr(($t680 >> 16) & 255); $__astroPHP_M[$t679 + 3] = chr(($t680 >> 24) & 255);
$t681 = $l3; $t682 = $l4; if ($t681 < 0 || $t681 + 4 > $__astroPHP_N) __oob($t681);
$__astroPHP_M[$t681] = chr($t682 & 255); $__astroPHP_M[$t681 + 1] = chr(($t682 >> 8) & 255); $__astroPHP_M[$t681 + 2] = chr(($t682 >> 16) & 255); $__astroPHP_M[$t681 + 3] = chr(($t682 >> 24) & 255);
do {
do {
$t683 = $l1 + 544; if ($t683 < 0 || $t683 + 4 > $__astroPHP_N) __oob($t683);
$l9 = unpack('V', $__astroPHP_M, $t683)[1];
$t684 = $l9 + 8; if ($t684 < 0 || $t684 + 4 > $__astroPHP_N) __oob($t684);
$l8 = unpack('V', $__astroPHP_M, $t684)[1];
$t685 = $l8 + 16; if ($t685 < 0 || $t685 + 4 > $__astroPHP_N) __oob($t685);
$l7 = unpack('V', $__astroPHP_M, $t685)[1];
$t686 = ($l7 >= 20);
if ($t686) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t687 = $l8; if ($t687 < 0 || $t687 + 4 > $__astroPHP_N) __oob($t687);
$t688 = ($l7 < (unpack('V', $__astroPHP_M, $t687)[1]));
if ($t688) { break 1; }
$t689 = $l8 + 16; $t690 = $l7; if ($t689 < 0 || $t689 + 4 > $__astroPHP_N) __oob($t689);
$__astroPHP_M[$t689] = chr($t690 & 255); $__astroPHP_M[$t689 + 1] = chr(($t690 >> 8) & 255); $__astroPHP_M[$t689 + 2] = chr(($t690 >> 16) & 255); $__astroPHP_M[$t689 + 3] = chr(($t690 >> 24) & 255);
$l5 = $l7;
} while (false);
$l8 = $l5;
$l5 = $l8;
do {
$t691 = $l8;
if ($t691) { break 1; }
$t692 = C1786::f1786($l9, 4, 20);
$l5 = $t692;
} while (false);
$l8 = $l5;
$t693 = ($l8 === 0);
if ($t693) { break 4; }
$t694 = $l8 + 12; $t695 = -4294967290; if ($t694 < 0 || $t694 + 8 > $__astroPHP_N) __oob($t694);
__st64($__astroPHP_M, $t694, $t695);
$t696 = $l8 + 8; $t697 = 1079780; if ($t696 < 0 || $t696 + 4 > $__astroPHP_N) __oob($t696);
$__astroPHP_M[$t696] = chr($t697 & 255); $__astroPHP_M[$t696 + 1] = chr(($t697 >> 8) & 255); $__astroPHP_M[$t696 + 2] = chr(($t697 >> 16) & 255); $__astroPHP_M[$t696 + 3] = chr(($t697 >> 24) & 255);
$t698 = $l8 + 4; $t699 = ($l4 + 7) & 0xFFFFFFFF; if ($t698 < 0 || $t698 + 4 > $__astroPHP_N) __oob($t698);
$__astroPHP_M[$t698] = chr($t699 & 255); $__astroPHP_M[$t698 + 1] = chr(($t699 >> 8) & 255); $__astroPHP_M[$t698 + 2] = chr(($t699 >> 16) & 255); $__astroPHP_M[$t698 + 3] = chr(($t699 >> 24) & 255);
$t700 = $l8; $t701 = ($l4 + 1) & 0xFFFFFFFF; if ($t700 < 0 || $t700 + 4 > $__astroPHP_N) __oob($t700);
$__astroPHP_M[$t700] = chr($t701 & 255); $__astroPHP_M[$t700 + 1] = chr(($t701 >> 8) & 255); $__astroPHP_M[$t700 + 2] = chr(($t701 >> 16) & 255); $__astroPHP_M[$t700 + 3] = chr(($t701 >> 24) & 255);
$t702 = $l1 + 544; if ($t702 < 0 || $t702 + 4 > $__astroPHP_N) __oob($t702);
$l7 = unpack('V', $__astroPHP_M, $t702)[1];
$t703 = $l2 + 236; if ($t703 < 0 || $t703 + 8 > $__astroPHP_N) __oob($t703);
$t704 = $l2 + 152; $t705 = unpack('P', $__astroPHP_M, $t703)[1]; if ($t704 < 0 || $t704 + 8 > $__astroPHP_N) __oob($t704);
__st64($__astroPHP_M, $t704, $t705);
$t706 = $l2 + 228; if ($t706 < 0 || $t706 + 8 > $__astroPHP_N) __oob($t706);
$t707 = $l2 + 144; $t708 = unpack('P', $__astroPHP_M, $t706)[1]; if ($t707 < 0 || $t707 + 8 > $__astroPHP_N) __oob($t707);
__st64($__astroPHP_M, $t707, $t708);
do {
do {
$t709 = $l7 + 8; if ($t709 < 0 || $t709 + 4 > $__astroPHP_N) __oob($t709);
$l9 = unpack('V', $__astroPHP_M, $t709)[1];
$t710 = $l9 + 16; if ($t710 < 0 || $t710 + 4 > $__astroPHP_N) __oob($t710);
$l11 = unpack('V', $__astroPHP_M, $t710)[1];
$t711 = ($l11 >= 40);
if ($t711) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l11 = (($l11 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t712 = $l9; if ($t712 < 0 || $t712 + 4 > $__astroPHP_N) __oob($t712);
$t713 = ($l11 < (unpack('V', $__astroPHP_M, $t712)[1]));
if ($t713) { break 1; }
$t714 = $l9 + 16; $t715 = $l11; if ($t714 < 0 || $t714 + 4 > $__astroPHP_N) __oob($t714);
$__astroPHP_M[$t714] = chr($t715 & 255); $__astroPHP_M[$t714 + 1] = chr(($t715 >> 8) & 255); $__astroPHP_M[$t714 + 2] = chr(($t715 >> 16) & 255); $__astroPHP_M[$t714 + 3] = chr(($t715 >> 24) & 255);
$l5 = $l11;
} while (false);
$l9 = $l5;
$l5 = $l9;
do {
$t716 = $l9;
if ($t716) { break 1; }
$t717 = C1786::f1786($l7, 4, 40);
$l5 = $t717;
} while (false);
$l5 = $l5;
$t718 = ($l5 === 0);
if ($t718) { break 4; }
$t719 = $l5 + 4; $t720 = $l6; if ($t719 < 0 || $t719 + 4 > $__astroPHP_N) __oob($t719);
$__astroPHP_M[$t719] = chr($t720 & 255); $__astroPHP_M[$t719 + 1] = chr(($t720 >> 8) & 255); $__astroPHP_M[$t719 + 2] = chr(($t720 >> 16) & 255); $__astroPHP_M[$t719 + 3] = chr(($t720 >> 24) & 255);
$t721 = $l5; $t722 = $l4; if ($t721 < 0 || $t721 + 4 > $__astroPHP_N) __oob($t721);
$__astroPHP_M[$t721] = chr($t722 & 255); $__astroPHP_M[$t721 + 1] = chr(($t722 >> 8) & 255); $__astroPHP_M[$t721 + 2] = chr(($t722 >> 16) & 255); $__astroPHP_M[$t721 + 3] = chr(($t722 >> 24) & 255);
$t723 = $l5 + 12; $t724 = $l8; if ($t723 < 0 || $t723 + 4 > $__astroPHP_N) __oob($t723);
$__astroPHP_M[$t723] = chr($t724 & 255); $__astroPHP_M[$t723 + 1] = chr(($t724 >> 8) & 255); $__astroPHP_M[$t723 + 2] = chr(($t724 >> 16) & 255); $__astroPHP_M[$t723 + 3] = chr(($t724 >> 24) & 255);
$t725 = $l5 + 8; $t726 = 0; if ($t725 < 0 || $t725 + 1 > $__astroPHP_N) __oob($t725);
$__astroPHP_M[$t725] = chr($t726 & 255);
$t727 = $l5 + 16; $t728 = 0; if ($t727 < 0 || $t727 + 4 > $__astroPHP_N) __oob($t727);
$__astroPHP_M[$t727] = chr($t728 & 255); $__astroPHP_M[$t727 + 1] = chr(($t728 >> 8) & 255); $__astroPHP_M[$t727 + 2] = chr(($t728 >> 16) & 255); $__astroPHP_M[$t727 + 3] = chr(($t728 >> 24) & 255);
$t729 = $l5 + 36; $t730 = 4294967295; if ($t729 < 0 || $t729 + 4 > $__astroPHP_N) __oob($t729);
$__astroPHP_M[$t729] = chr($t730 & 255); $__astroPHP_M[$t729 + 1] = chr(($t730 >> 8) & 255); $__astroPHP_M[$t729 + 2] = chr(($t730 >> 16) & 255); $__astroPHP_M[$t729 + 3] = chr(($t730 >> 24) & 255);
$t731 = $l2 + 144; if ($t731 < 0 || $t731 + 8 > $__astroPHP_N) __oob($t731);
$t732 = $l5 + 20; $t733 = unpack('P', $__astroPHP_M, $t731)[1]; if ($t732 < 0 || $t732 + 8 > $__astroPHP_N) __oob($t732);
__st64($__astroPHP_M, $t732, $t733);
$t734 = $l2 + 152; if ($t734 < 0 || $t734 + 8 > $__astroPHP_N) __oob($t734);
$t735 = $l5 + 28; $t736 = unpack('P', $__astroPHP_M, $t734)[1]; if ($t735 < 0 || $t735 + 8 > $__astroPHP_N) __oob($t735);
__st64($__astroPHP_M, $t735, $t736);
do {
do {
$t737 = $l1 + 544; if ($t737 < 0 || $t737 + 4 > $__astroPHP_N) __oob($t737);
$l7 = unpack('V', $__astroPHP_M, $t737)[1];
$t738 = $l7 + 8; if ($t738 < 0 || $t738 + 4 > $__astroPHP_N) __oob($t738);
$l8 = unpack('V', $__astroPHP_M, $t738)[1];
$t739 = $l8 + 16; if ($t739 < 0 || $t739 + 4 > $__astroPHP_N) __oob($t739);
$l9 = unpack('V', $__astroPHP_M, $t739)[1];
$t740 = ($l9 >= 8);
if ($t740) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t741 = $l8; if ($t741 < 0 || $t741 + 4 > $__astroPHP_N) __oob($t741);
$t742 = ($l9 < (unpack('V', $__astroPHP_M, $t741)[1]));
if ($t742) { break 1; }
$t743 = $l8 + 16; $t744 = $l9; if ($t743 < 0 || $t743 + 4 > $__astroPHP_N) __oob($t743);
$__astroPHP_M[$t743] = chr($t744 & 255); $__astroPHP_M[$t743 + 1] = chr(($t744 >> 8) & 255); $__astroPHP_M[$t743 + 2] = chr(($t744 >> 16) & 255); $__astroPHP_M[$t743 + 3] = chr(($t744 >> 24) & 255);
$l1 = $l9;
} while (false);
$l8 = $l1;
$l1 = $l8;
do {
$t745 = $l8;
if ($t745) { break 1; }
$t746 = C1786::f1786($l7, 4, 8);
$l1 = $t746;
} while (false);
$l8 = $l1;
$t747 = ($l8 === 0);
if ($t747) { break 4; }
$t748 = $l8 + 4; $t749 = $l3; if ($t748 < 0 || $t748 + 4 > $__astroPHP_N) __oob($t748);
$__astroPHP_M[$t748] = chr($t749 & 255); $__astroPHP_M[$t748 + 1] = chr(($t749 >> 8) & 255); $__astroPHP_M[$t748 + 2] = chr(($t749 >> 16) & 255); $__astroPHP_M[$t748 + 3] = chr(($t749 >> 24) & 255);
$t750 = $l8; $t751 = 5; if ($t750 < 0 || $t750 + 4 > $__astroPHP_N) __oob($t750);
$__astroPHP_M[$t750] = chr($t751 & 255); $__astroPHP_M[$t750 + 1] = chr(($t751 >> 8) & 255); $__astroPHP_M[$t750 + 2] = chr(($t751 >> 16) & 255); $__astroPHP_M[$t750 + 3] = chr(($t751 >> 24) & 255);
do {
do {
$t752 = $l7 + 8; if ($t752 < 0 || $t752 + 4 > $__astroPHP_N) __oob($t752);
$l3 = unpack('V', $__astroPHP_M, $t752)[1];
$t753 = $l3 + 16; if ($t753 < 0 || $t753 + 4 > $__astroPHP_N) __oob($t753);
$l9 = unpack('V', $__astroPHP_M, $t753)[1];
$t754 = ($l9 >= 36);
if ($t754) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t755 = $l3; if ($t755 < 0 || $t755 + 4 > $__astroPHP_N) __oob($t755);
$t756 = ($l9 < (unpack('V', $__astroPHP_M, $t755)[1]));
if ($t756) { break 1; }
$t757 = $l3 + 16; $t758 = $l9; if ($t757 < 0 || $t757 + 4 > $__astroPHP_N) __oob($t757);
$__astroPHP_M[$t757] = chr($t758 & 255); $__astroPHP_M[$t757 + 1] = chr(($t758 >> 8) & 255); $__astroPHP_M[$t757 + 2] = chr(($t758 >> 16) & 255); $__astroPHP_M[$t757 + 3] = chr(($t758 >> 24) & 255);
$l1 = $l9;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t759 = $l3;
if ($t759) { break 1; }
$t760 = C1786::f1786($l7, 4, 36);
$l1 = $t760;
} while (false);
$l1 = $l1;
$t761 = ($l1 === 0);
if ($t761) { break 4; }
$l1 = $l1;
$l6 = $l6;
$l3 = $l5;
$l5 = $l8;
$l8 = 1;
$l7 = $l7;
$l9 = 0;
break 3;
} while (false);
$t762 = ($l9 === $l5);
if ($t762) { break 1; }
$t763 = (($l6 + $l9) & 0xFFFFFFFF); if ($t763 < 0 || $t763 + 1 > $__astroPHP_N) __oob($t763);
$t764 = (__s32((__s8_32(ord($__astroPHP_M[$t763])))) <= __s32(4294967231));
if ($t764) { break 4; }
} while (false);
do {
do {
$t765 = $l1 + 544; if ($t765 < 0 || $t765 + 4 > $__astroPHP_N) __oob($t765);
$l13 = unpack('V', $__astroPHP_M, $t765)[1];
$t766 = $l13 + 8; if ($t766 < 0 || $t766 + 4 > $__astroPHP_N) __oob($t766);
$l8 = unpack('V', $__astroPHP_M, $t766)[1];
$t767 = $l8 + 16; if ($t767 < 0 || $t767 + 4 > $__astroPHP_N) __oob($t767);
$l10 = unpack('V', $__astroPHP_M, $t767)[1];
$t768 = ($l10 >= 28);
if ($t768) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l10 = (($l10 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t769 = $l8; if ($t769 < 0 || $t769 + 4 > $__astroPHP_N) __oob($t769);
$t770 = ($l10 < (unpack('V', $__astroPHP_M, $t769)[1]));
if ($t770) { break 1; }
$t771 = $l8 + 16; $t772 = $l10; if ($t771 < 0 || $t771 + 4 > $__astroPHP_N) __oob($t771);
$__astroPHP_M[$t771] = chr($t772 & 255); $__astroPHP_M[$t771 + 1] = chr(($t772 >> 8) & 255); $__astroPHP_M[$t771 + 2] = chr(($t772 >> 16) & 255); $__astroPHP_M[$t771 + 3] = chr(($t772 >> 24) & 255);
$l5 = $l10;
} while (false);
$l8 = $l5;
$l5 = $l8;
do {
$t773 = $l8;
if ($t773) { break 1; }
$t774 = C1786::f1786($l13, 4, 28);
$l5 = $t774;
} while (false);
$l5 = $l5;
$t775 = ($l5 === 0);
if ($t775) { break 2; }
$t776 = $l5 + 24; $t777 = 4294967295; if ($t776 < 0 || $t776 + 4 > $__astroPHP_N) __oob($t776);
$__astroPHP_M[$t776] = chr($t777 & 255); $__astroPHP_M[$t776 + 1] = chr(($t777 >> 8) & 255); $__astroPHP_M[$t776 + 2] = chr(($t777 >> 16) & 255); $__astroPHP_M[$t776 + 3] = chr(($t777 >> 24) & 255);
$t778 = $l5 + 20; $t779 = $l14; if ($t778 < 0 || $t778 + 4 > $__astroPHP_N) __oob($t778);
$__astroPHP_M[$t778] = chr($t779 & 255); $__astroPHP_M[$t778 + 1] = chr(($t779 >> 8) & 255); $__astroPHP_M[$t778 + 2] = chr(($t779 >> 16) & 255); $__astroPHP_M[$t778 + 3] = chr(($t779 >> 24) & 255);
$l6 = ($l6 + $l7) & 0xFFFFFFFF;
$t780 = $l5 + 16; $t781 = $l6; if ($t780 < 0 || $t780 + 4 > $__astroPHP_N) __oob($t780);
$__astroPHP_M[$t780] = chr($t781 & 255); $__astroPHP_M[$t780 + 1] = chr(($t781 >> 8) & 255); $__astroPHP_M[$t780 + 2] = chr(($t781 >> 16) & 255); $__astroPHP_M[$t780 + 3] = chr(($t781 >> 24) & 255);
$t782 = $l5 + 12; $t783 = $l14; if ($t782 < 0 || $t782 + 4 > $__astroPHP_N) __oob($t782);
$__astroPHP_M[$t782] = chr($t783 & 255); $__astroPHP_M[$t782 + 1] = chr(($t783 >> 8) & 255); $__astroPHP_M[$t782 + 2] = chr(($t783 >> 16) & 255); $__astroPHP_M[$t782 + 3] = chr(($t783 >> 24) & 255);
$t784 = $l5 + 8; $t785 = $l6; if ($t784 < 0 || $t784 + 4 > $__astroPHP_N) __oob($t784);
$__astroPHP_M[$t784] = chr($t785 & 255); $__astroPHP_M[$t784 + 1] = chr(($t785 >> 8) & 255); $__astroPHP_M[$t784 + 2] = chr(($t785 >> 16) & 255); $__astroPHP_M[$t784 + 3] = chr(($t785 >> 24) & 255);
$t786 = $l5 + 4; $t787 = $l9; if ($t786 < 0 || $t786 + 4 > $__astroPHP_N) __oob($t786);
$__astroPHP_M[$t786] = chr($t787 & 255); $__astroPHP_M[$t786 + 1] = chr(($t787 >> 8) & 255); $__astroPHP_M[$t786 + 2] = chr(($t787 >> 16) & 255); $__astroPHP_M[$t786 + 3] = chr(($t787 >> 24) & 255);
$t788 = $l5; $t789 = $l7; if ($t788 < 0 || $t788 + 4 > $__astroPHP_N) __oob($t788);
$__astroPHP_M[$t788] = chr($t789 & 255); $__astroPHP_M[$t788 + 1] = chr(($t789 >> 8) & 255); $__astroPHP_M[$t788 + 2] = chr(($t789 >> 16) & 255); $__astroPHP_M[$t788 + 3] = chr(($t789 >> 24) & 255);
do {
do {
$t790 = $l1 + 544; if ($t790 < 0 || $t790 + 4 > $__astroPHP_N) __oob($t790);
$l7 = unpack('V', $__astroPHP_M, $t790)[1];
$t791 = $l7 + 8; if ($t791 < 0 || $t791 + 4 > $__astroPHP_N) __oob($t791);
$l6 = unpack('V', $__astroPHP_M, $t791)[1];
$t792 = $l6 + 16; if ($t792 < 0 || $t792 + 4 > $__astroPHP_N) __oob($t792);
$l8 = unpack('V', $__astroPHP_M, $t792)[1];
$t793 = ($l8 >= 8);
if ($t793) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l8 = (($l8 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t794 = $l6; if ($t794 < 0 || $t794 + 4 > $__astroPHP_N) __oob($t794);
$t795 = ($l8 < (unpack('V', $__astroPHP_M, $t794)[1]));
if ($t795) { break 1; }
$t796 = $l6 + 16; $t797 = $l8; if ($t796 < 0 || $t796 + 4 > $__astroPHP_N) __oob($t796);
$__astroPHP_M[$t796] = chr($t797 & 255); $__astroPHP_M[$t796 + 1] = chr(($t797 >> 8) & 255); $__astroPHP_M[$t796 + 2] = chr(($t797 >> 16) & 255); $__astroPHP_M[$t796 + 3] = chr(($t797 >> 24) & 255);
$l1 = $l8;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t798 = $l6;
if ($t798) { break 1; }
$t799 = C1786::f1786($l7, 4, 8);
$l1 = $t799;
} while (false);
$l8 = $l1;
$t800 = ($l8 === 0);
if ($t800) { break 2; }
$t801 = $l8 + 4; $t802 = $l5; if ($t801 < 0 || $t801 + 4 > $__astroPHP_N) __oob($t801);
$__astroPHP_M[$t801] = chr($t802 & 255); $__astroPHP_M[$t801 + 1] = chr(($t802 >> 8) & 255); $__astroPHP_M[$t801 + 2] = chr(($t802 >> 16) & 255); $__astroPHP_M[$t801 + 3] = chr(($t802 >> 24) & 255);
$t803 = $l8; $t804 = 0; if ($t803 < 0 || $t803 + 4 > $__astroPHP_N) __oob($t803);
$__astroPHP_M[$t803] = chr($t804 & 255); $__astroPHP_M[$t803 + 1] = chr(($t804 >> 8) & 255); $__astroPHP_M[$t803 + 2] = chr(($t804 >> 16) & 255); $__astroPHP_M[$t803 + 3] = chr(($t804 >> 24) & 255);
do {
do {
$t805 = $l7 + 8; if ($t805 < 0 || $t805 + 4 > $__astroPHP_N) __oob($t805);
$l5 = unpack('V', $__astroPHP_M, $t805)[1];
$t806 = $l5 + 16; if ($t806 < 0 || $t806 + 4 > $__astroPHP_N) __oob($t806);
$l6 = unpack('V', $__astroPHP_M, $t806)[1];
$t807 = ($l6 >= 36);
if ($t807) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l6 = (($l6 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t808 = $l5; if ($t808 < 0 || $t808 + 4 > $__astroPHP_N) __oob($t808);
$t809 = ($l6 < (unpack('V', $__astroPHP_M, $t808)[1]));
if ($t809) { break 1; }
$t810 = $l5 + 16; $t811 = $l6; if ($t810 < 0 || $t810 + 4 > $__astroPHP_N) __oob($t810);
$__astroPHP_M[$t810] = chr($t811 & 255); $__astroPHP_M[$t810 + 1] = chr(($t811 >> 8) & 255); $__astroPHP_M[$t810 + 2] = chr(($t811 >> 16) & 255); $__astroPHP_M[$t810 + 3] = chr(($t811 >> 24) & 255);
$l1 = $l6;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t812 = $l5;
if ($t812) { break 1; }
$t813 = C1786::f1786($l7, 4, 36);
$l1 = $t813;
} while (false);
$l1 = $l1;
$t814 = ($l1 === 0);
if ($t814) { break 2; }
$l1 = $l1;
$l6 = $l11;
$l3 = $l3;
$l5 = $l8;
$l8 = 1;
$l7 = $l7;
$l9 = $l12;
} while (false);
$l1 = $l1;
$t815 = $l1 + 32; $t816 = 4294967295; if ($t815 < 0 || $t815 + 4 > $__astroPHP_N) __oob($t815);
$__astroPHP_M[$t815] = chr($t816 & 255); $__astroPHP_M[$t815 + 1] = chr(($t816 >> 8) & 255); $__astroPHP_M[$t815 + 2] = chr(($t816 >> 16) & 255); $__astroPHP_M[$t815 + 3] = chr(($t816 >> 24) & 255);
$t817 = $l1 + 28; $t818 = $l9; if ($t817 < 0 || $t817 + 4 > $__astroPHP_N) __oob($t817);
$__astroPHP_M[$t817] = chr($t818 & 255); $__astroPHP_M[$t817 + 1] = chr(($t818 >> 8) & 255); $__astroPHP_M[$t817 + 2] = chr(($t818 >> 16) & 255); $__astroPHP_M[$t817 + 3] = chr(($t818 >> 24) & 255);
$t819 = $l1 + 24; $t820 = $l7; if ($t819 < 0 || $t819 + 4 > $__astroPHP_N) __oob($t819);
$__astroPHP_M[$t819] = chr($t820 & 255); $__astroPHP_M[$t819 + 1] = chr(($t820 >> 8) & 255); $__astroPHP_M[$t819 + 2] = chr(($t820 >> 16) & 255); $__astroPHP_M[$t819 + 3] = chr(($t820 >> 24) & 255);
$l8 = $l8;
$t821 = $l1 + 20; $t822 = $l8; if ($t821 < 0 || $t821 + 4 > $__astroPHP_N) __oob($t821);
$__astroPHP_M[$t821] = chr($t822 & 255); $__astroPHP_M[$t821 + 1] = chr(($t822 >> 8) & 255); $__astroPHP_M[$t821 + 2] = chr(($t822 >> 16) & 255); $__astroPHP_M[$t821 + 3] = chr(($t822 >> 24) & 255);
$t823 = $l1 + 16; $t824 = $l8; if ($t823 < 0 || $t823 + 4 > $__astroPHP_N) __oob($t823);
$__astroPHP_M[$t823] = chr($t824 & 255); $__astroPHP_M[$t823 + 1] = chr(($t824 >> 8) & 255); $__astroPHP_M[$t823 + 2] = chr(($t824 >> 16) & 255); $__astroPHP_M[$t823 + 3] = chr(($t824 >> 24) & 255);
$t825 = $l1 + 12; $t826 = $l5; if ($t825 < 0 || $t825 + 4 > $__astroPHP_N) __oob($t825);
$__astroPHP_M[$t825] = chr($t826 & 255); $__astroPHP_M[$t825 + 1] = chr(($t826 >> 8) & 255); $__astroPHP_M[$t825 + 2] = chr(($t826 >> 16) & 255); $__astroPHP_M[$t825 + 3] = chr(($t826 >> 24) & 255);
$t827 = $l1 + 8; $t828 = $l3; if ($t827 < 0 || $t827 + 4 > $__astroPHP_N) __oob($t827);
$__astroPHP_M[$t827] = chr($t828 & 255); $__astroPHP_M[$t827 + 1] = chr(($t828 >> 8) & 255); $__astroPHP_M[$t827 + 2] = chr(($t828 >> 16) & 255); $__astroPHP_M[$t827 + 3] = chr(($t828 >> 24) & 255);
$t829 = $l1 + 4; $t830 = $l6; if ($t829 < 0 || $t829 + 4 > $__astroPHP_N) __oob($t829);
$__astroPHP_M[$t829] = chr($t830 & 255); $__astroPHP_M[$t829 + 1] = chr(($t830 >> 8) & 255); $__astroPHP_M[$t829 + 2] = chr(($t830 >> 16) & 255); $__astroPHP_M[$t829 + 3] = chr(($t830 >> 24) & 255);
$t831 = $l1; $t832 = $l4; if ($t831 < 0 || $t831 + 4 > $__astroPHP_N) __oob($t831);
$__astroPHP_M[$t831] = chr($t832 & 255); $__astroPHP_M[$t831 + 1] = chr(($t832 >> 8) & 255); $__astroPHP_M[$t831 + 2] = chr(($t832 >> 16) & 255); $__astroPHP_M[$t831 + 3] = chr(($t832 >> 24) & 255);
$l1 = $l1;
$l3 = 1;
break 4;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1898::f1898($l6, $l5, $l7, $l9, 1079812);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t833 = C460::f460($l1, $l4, 1);
$l1 = $t833;
$l3 = 1;
} while (false);
$l5 = $l3;
$l6 = $l1;
do {
$t834 = $l2 + 80; if ($t834 < 0 || $t834 + 4 > $__astroPHP_N) __oob($t834);
$t835 = (__s32((unpack('V', $__astroPHP_M, $t834)[1])) < __s32(2147483650));
if ($t835) { break 1; }
$l8 = ($l2 + 80) & 0xFFFFFFFF;
do {
$t836 = $l2 + 88; if ($t836 < 0 || $t836 + 4 > $__astroPHP_N) __oob($t836);
$l3 = unpack('V', $__astroPHP_M, $t836)[1];
$t837 = ($l3 === 0);
if ($t837) { break 1; }
$t838 = $l2 + 84; if ($t838 < 0 || $t838 + 4 > $__astroPHP_N) __oob($t838);
$l1 = unpack('V', $__astroPHP_M, $t838)[1];
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C208::f208($l1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l4;
$t839 = $l4;
if ($t839) { continue 1; }
break;
}
} while (false);
C112::f112($l8, 4, 4);
} while (false);
do {
$t840 = $l2 + 128; if ($t840 < 0 || $t840 + 4 > $__astroPHP_N) __oob($t840);
$t841 = ((unpack('V', $__astroPHP_M, $t840)[1]) === 0);
if ($t841) { break 1; }
C208::f208(($l2 + 128) & 0xFFFFFFFF);
} while (false);
$l1 = $l6;
$l3 = $l5;
} while (false);
$l1 = $l1;
$l3 = $l3;
} while (false);
$t842 = $l0 + 4; $t843 = $l1; if ($t842 < 0 || $t842 + 4 > $__astroPHP_N) __oob($t842);
$__astroPHP_M[$t842] = chr($t843 & 255); $__astroPHP_M[$t842 + 1] = chr(($t843 >> 8) & 255); $__astroPHP_M[$t842 + 2] = chr(($t843 >> 16) & 255); $__astroPHP_M[$t842 + 3] = chr(($t843 >> 24) & 255);
$t844 = $l0; $t845 = $l3; if ($t844 < 0 || $t844 + 1 > $__astroPHP_N) __oob($t844);
$__astroPHP_M[$t844] = chr($t845 & 255);
$__astroPHP_G0 = ($l2 + 256) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
