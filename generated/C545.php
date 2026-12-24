<?php
namespace AstroPHP\Internal\Generated;
final class C545 {
public static function f545($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l14 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
C468::f468(($l2 + 56) & 0xFFFFFFFF, $l1, $l14, unpack('P', $__astroPHP_M, $t1)[1]);
$t2 = $l2 + 60; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 56; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
do {
$t4 = $l1 + 298; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l15 = unpack('P', $__astroPHP_M, $t6)[1];
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$l5 = ($l14 & 0xFFFFFFFF);
$t7 = $l1 + 292; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 548; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t10 = $l2 + 64; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l15 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l2 + 72; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 296; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 288; $t15 = $l15; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = C249::f249($l4, $l3);
$l6 = $t16;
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
$t17 = $l1 + 296; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l7 = ((unpack('P', $__astroPHP_M, $t17)[1]) & 0xFFFFFFFF);
$t18 = (($l7 & 255) + 4294967195) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } elseif ($t18 === 2) { break 1; } elseif ($t18 === 3) { break 1; } elseif ($t18 === 4) { break 1; } elseif ($t18 === 5) { break 1; } elseif ($t18 === 6) { break 1; } elseif ($t18 === 7) { break 1; } elseif ($t18 === 8) { break 1; } elseif ($t18 === 9) { break 3; } else { break 1; }
} while (false);
C138::f138($l1);
$t19 = $l1 + 544; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
C1621::f1621(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t19)[1]);
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2 + 8; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l5 = ord($__astroPHP_M[$t21]);
break 7;
} while (false);
do {
$t22 = (((($l7 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t22) { break 1; }
$t23 = $l1 + 298; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (((ord($__astroPHP_M[$t23])) & 1) === 0);
if ($t24) { break 1; }
$t25 = $l1 + 288; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l15 = unpack('P', $__astroPHP_M, $t25)[1];
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t26 = $l1 + 292; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 548; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t29 = $l2 + 64; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l15 = unpack('P', $__astroPHP_M, $t29)[1];
$t30 = $l2 + 72; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$l16 = unpack('P', $__astroPHP_M, $t30)[1];
$t31 = $l1 + 296; $t32 = $l16; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l1 + 288; $t34 = $l15; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$l7 = ($l16 & 0xFFFFFFFF);
$t35 = (($l7 & 255) + 4294967254) & 0xFFFFFFFF;
if ($t35 === 0) { break 3; } elseif ($t35 === 1) { break 2; } elseif ($t35 === 2) { break 2; } elseif ($t35 === 3) { break 2; } elseif ($t35 === 4) { break 2; } elseif ($t35 === 5) { break 4; } elseif ($t35 === 6) { break 5; } else { break 2; }
} while (false);
C551::f551(($l2 + 48) & 0xFFFFFFFF, $l1, $l5, 2);
$t36 = $l2 + 52; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l2 + 48; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l5 = ord($__astroPHP_M[$t37]);
break 5;
} while (false);
C484::f484($l1);
$t38 = $l1 + 548; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = C552::f552($l5, unpack('V', $__astroPHP_M, $t38)[1]);
C144::f144($l1, $t39);
$t40 = $l1 + 544; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
C1621::f1621(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t40)[1]);
$t41 = $l2 + 20; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l2 + 16; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$l5 = ord($__astroPHP_M[$t42]);
break 4;
} while (false);
C468::f468(($l2 + 24) & 0xFFFFFFFF, $l1, $l15, $l16);
$t43 = $l2 + 28; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l7 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l2 + 24; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l8 = unpack('V', $__astroPHP_M, $t44)[1];
do {
$t45 = $l1 + 298; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ((ord($__astroPHP_M[$t45])) !== 1);
if ($t46) { break 1; }
$t47 = $l1 + 288; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l16 = unpack('P', $__astroPHP_M, $t47)[1];
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t48 = $l1 + 292; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l1 + 548; $t50 = unpack('V', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t51 = $l2 + 64; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$l16 = unpack('P', $__astroPHP_M, $t51)[1];
$t52 = $l2 + 72; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l1 + 296; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l1 + 288; $t56 = $l16; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = C249::f249($l8, $l7);
$l9 = $t57;
$t58 = $l1 + 536; $t59 = 1; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = $l1 + 548; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l10 = unpack('V', $__astroPHP_M, $t60)[1];
do {
$t61 = $l1 + 524; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l1 + 528; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l11 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = ((unpack('V', $__astroPHP_M, $t61)[1]) !== $l11);
if ($t63) { break 1; }
$t64 = C153::f153(($l1 + 520) & 0xFFFFFFFF, $l11, 1);
$l11 = $t64 & 255;
$t65 = ($l11 !== 2);
if ($t65) { break 5; }
} while (false);
$t66 = $l1 + 520; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l1 + 524; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l11 = unpack('V', $__astroPHP_M, $t67)[1];
$l12 = ((unpack('V', $__astroPHP_M, $t66)[1]) + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t68 = $l12 + 4; $t69 = $l10; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l12; $t71 = $l5; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 524; $t73 = ($l11 + 1) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
do {
do {
$t74 = $l1 + 544; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l13 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l13 + 8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l11 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l11 + 16; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l12 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = ($l12 >= 60);
if ($t77) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l12 = (($l12 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t78 = $l11; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ($l12 < (unpack('V', $__astroPHP_M, $t78)[1]));
if ($t79) { break 1; }
$t80 = $l11 + 16; $t81 = $l12; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$l1 = $l12;
} while (false);
$l11 = $l1;
$l1 = $l11;
do {
$t82 = $l11;
if ($t82) { break 1; }
$t83 = C1786::f1786($l13, 4, 60);
$l1 = $t83;
} while (false);
$l1 = $l1;
$t84 = ($l1 === 0);
if ($t84) { break 5; }
$t85 = $l1 + 52; $t86 = -1; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l1 + 48; $t88 = $l9; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l1 + 44; $t90 = $l7; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l1 + 40; $t92 = $l8; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l1 + 36; $t94 = ((__shru64($l15, 32)) & 0xFFFFFFFF); if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l1 + 32; $t96 = ($l15 & 0xFFFFFFFF); if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l1 + 28; $t98 = 4294967295; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l1 + 24; $t100 = $l6; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l1 + 20; $t102 = $l3; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l1 + 16; $t104 = $l4; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l1 + 12; $t106 = ((__shru64($l14, 32)) & 0xFFFFFFFF); if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l1 + 8; $t108 = $l5; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l1 + 4; $t110 = $l10; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l1; $t112 = $l5; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$l1 = $l1;
$l5 = 8;
break 3;
} while (false);
do {
$t113 = (((($l7 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t113) { break 1; }
$t114 = $l1 + 298; if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$t115 = (((ord($__astroPHP_M[$t114])) & 1) === 0);
if ($t115) { break 1; }
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t116 = $l1 + 292; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = $l1 + 548; $t118 = unpack('V', $__astroPHP_M, $t116)[1]; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t119 = $l2 + 64; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
$l14 = unpack('P', $__astroPHP_M, $t119)[1];
$t120 = $l2 + 72; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
$t121 = $l1 + 296; $t122 = unpack('P', $__astroPHP_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
__st64($__astroPHP_M, $t121, $t122);
$t123 = $l1 + 288; $t124 = $l14; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
C551::f551(($l2 + 32) & 0xFFFFFFFF, $l1, $l5, 0);
$t125 = $l2 + 36; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l1 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = $l2 + 32; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$l5 = ord($__astroPHP_M[$t126]);
break 2;
} while (false);
do {
$t127 = (((($l7 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t127) { break 1; }
$t128 = $l1 + 298; if ($t128 < 0 || $t128 + 1 > $__astroPHP_N) __oob($t128);
$t129 = (((ord($__astroPHP_M[$t128])) & 1) === 0);
if ($t129) { break 1; }
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t130 = $l1 + 292; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = $l1 + 548; $t132 = unpack('V', $__astroPHP_M, $t130)[1]; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t133 = $l2 + 64; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
$l14 = unpack('P', $__astroPHP_M, $t133)[1];
$t134 = $l2 + 72; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
$t135 = $l1 + 296; $t136 = unpack('P', $__astroPHP_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
__st64($__astroPHP_M, $t135, $t136);
$t137 = $l1 + 288; $t138 = $l14; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
C551::f551(($l2 + 40) & 0xFFFFFFFF, $l1, $l5, 1);
$t139 = $l2 + 44; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l1 = unpack('V', $__astroPHP_M, $t139)[1];
$t140 = $l2 + 40; if ($t140 < 0 || $t140 + 1 > $__astroPHP_N) __oob($t140);
$l5 = ord($__astroPHP_M[$t140]);
} while (false);
$t141 = $l0; $t142 = $l5; if ($t141 < 0 || $t141 + 1 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255);
$t143 = $l0 + 4; $t144 = $l1; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l11 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
