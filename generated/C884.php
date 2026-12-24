<?php
namespace AstroPHP\Internal\Generated;
final class C884 {
public static function f884($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 24; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 16; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 28; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l3 = ord($__astroPHP_M[$t7]);
$t8 = ($l3 + 4294967166) & 0xFFFFFFFF;
if ($t8 === 0) { break 4; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 2; } elseif ($t8 === 3) { break 2; } elseif ($t8 === 4) { break 2; } elseif ($t8 === 5) { break 2; } elseif ($t8 === 6) { break 2; } elseif ($t8 === 7) { break 2; } elseif ($t8 === 8) { break 2; } elseif ($t8 === 9) { break 2; } elseif ($t8 === 10) { break 2; } elseif ($t8 === 11) { break 4; } else { break 1; }
} while (false);
$t9 = ($l3 === 0);
if ($t9) { break 3; }
$t10 = ($l3 === 107);
if ($t10) { break 3; }
} while (false);
$t11 = $l1 + 312; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = unpack('V', $__astroPHP_M, $t11)[1];
if ($t12) { break 2; }
do {
do {
$t13 = ($l3 !== 109);
if ($t13) { break 1; }
$t14 = $l1 + 72; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l2 + 56; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l1 + 64; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 48; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l1 + 56; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 76; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 206; if ($t23 < 0 || $t23 + 2 > $__astroPHP_N) __oob($t23);
$t24 = $l2 + 84; $t25 = (ord($__astroPHP_M[$t23]) | (ord($__astroPHP_M[$t23 + 1]) << 8)); if ($t24 < 0 || $t24 + 2 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255);
$t26 = $l1 + 36; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l2 + 80; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 160; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l4 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l2 + 68; $t31 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 64; $t33 = ($l4) ? 2147483649 : 2147483648; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
C207::f207($l1, ($l2 + 48) & 0xFFFFFFFF);
do {
$t34 = $l2 + 40; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = ((ord($__astroPHP_M[$t34])) === 132);
if ($t35) { break 1; }
$t36 = $l1 + 288; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$l12 = unpack('P', $__astroPHP_M, $t36)[1];
$l5 = ($l12 & 0xFFFFFFFF);
do {
$t37 = $l1 + 296; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = (((((((unpack('P', $__astroPHP_M, $t37)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t38) { break 1; }
$t39 = $l1 + 298; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$t40 = (((ord($__astroPHP_M[$t39])) & 1) === 0);
if ($t40) { break 1; }
C150::f150($l1, $l5, ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t41 = $l1 + 292; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l1 + 548; $t43 = unpack('V', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t44 = $l2 + 48; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l12 = unpack('P', $__astroPHP_M, $t44)[1];
$t45 = $l2 + 56; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l13 = unpack('P', $__astroPHP_M, $t45)[1];
$t46 = $l1 + 296; $t47 = $l13; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l1 + 288; $t49 = $l12; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
do {
$t50 = (((($l13 & 0xFFFFFFFF)) & 255) === 102);
if ($t50) { break 1; }
C149::f149($l1, 102);
} while (false);
$t51 = $l1 + 292; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l1 + 548; $t53 = unpack('V', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t54 = $l2 + 48; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l12 = unpack('P', $__astroPHP_M, $t54)[1];
$t55 = $l2 + 56; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l1 + 296; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l1 + 288; $t59 = $l12; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
C451::f451(($l2 + 8) & 0xFFFFFFFF, $l1);
$t60 = $l2 + 12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l6 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = $l2 + 8; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$l7 = ord($__astroPHP_M[$t61]);
do {
$t62 = $l1 + 296; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = ((ord($__astroPHP_M[$t62])) === 132);
if ($t63) { break 1; }
C149::f149($l1, 132);
} while (false);
$t64 = $l1 + 292; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l1 + 548; $t66 = unpack('V', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t67 = $l2 + 48; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$l12 = unpack('P', $__astroPHP_M, $t67)[1];
$t68 = $l2 + 56; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l1 + 296; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l1 + 288; $t72 = $l12; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l1 + 548; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l8 = unpack('V', $__astroPHP_M, $t73)[1];
do {
do {
$t74 = $l1 + 544; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l9 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l9 + 8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l10 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l10 + 16; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l11 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = ($l11 >= 20);
if ($t77) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l11 = (($l11 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t78 = $l10; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ($l11 < (unpack('V', $__astroPHP_M, $t78)[1]));
if ($t79) { break 1; }
$t80 = $l10 + 16; $t81 = $l11; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$l4 = $l11;
} while (false);
$l10 = $l4;
$l4 = $l10;
do {
$t82 = $l10;
if ($t82) { break 1; }
$t83 = C1786::f1786($l9, 4, 20);
$l4 = $t83;
} while (false);
$l4 = $l4;
$t84 = ($l4 === 0);
if ($t84) { break 6; }
$t85 = $l4 + 16; $t86 = 4294967295; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 12; $t88 = $l6; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l4 + 8; $t90 = $l7; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255);
$t91 = $l4 + 4; $t92 = $l8; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l4; $t94 = $l5; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$l4 = $l4;
break 3;
} while (false);
do {
$t95 = $l1 + 296; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
$t96 = (((((((unpack('P', $__astroPHP_M, $t95)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t96) { break 1; }
$t97 = $l1 + 298; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$t98 = (((ord($__astroPHP_M[$t97])) & 1) === 0);
if ($t98) { break 1; }
$t99 = $l1 + 288; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
$l12 = unpack('P', $__astroPHP_M, $t99)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t100 = $l1 + 292; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = $l1 + 548; $t102 = unpack('V', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t103 = $l2 + 48; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$l12 = unpack('P', $__astroPHP_M, $t103)[1];
$t104 = $l2 + 56; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$l13 = unpack('P', $__astroPHP_M, $t104)[1];
$t105 = $l1 + 296; $t106 = $l13; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
$t107 = $l1 + 288; $t108 = $l12; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
do {
$t109 = (((((($l13 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t109) { break 1; }
$t110 = $l1 + 298; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$t111 = (((ord($__astroPHP_M[$t110])) & 1) === 0);
if ($t111) { break 1; }
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t112 = $l1 + 292; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l1 + 548; $t114 = unpack('V', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t115 = $l2 + 48; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$l12 = unpack('P', $__astroPHP_M, $t115)[1];
$t116 = $l2 + 56; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$t117 = $l1 + 296; $t118 = unpack('P', $__astroPHP_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
$t119 = $l1 + 288; $t120 = $l12; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
continue 3;
} while (false);
$t121 = C881::f881($l1);
$l4 = $t121;
} while (false);
$l4 = $l4;
do {
$t122 = $l2 + 20; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = $l2 + 24; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l5 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = ((unpack('V', $__astroPHP_M, $t122)[1]) !== $l5);
if ($t124) { break 1; }
$t125 = C153::f153(($l2 + 16) & 0xFFFFFFFF, $l5, 1);
$l5 = $t125 & 255;
$t126 = ($l5 !== 2);
if ($t126) { break 5; }
} while (false);
$t127 = $l2 + 16; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$t128 = $l2 + 20; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l5 = unpack('V', $__astroPHP_M, $t128)[1];
$l10 = ((unpack('V', $__astroPHP_M, $t127)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t129 = $l10 + 4; $t130 = $l4; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l10; $t132 = (int)(($l3 === 109)); if ($t131 < 0 || $t131 + 1 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255);
$t133 = $l2 + 20; $t134 = ($l5 + 1) & 0xFFFFFFFF; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t135 = $l2 + 24; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
$t136 = $l0 + 8; $t137 = unpack('P', $__astroPHP_M, $t135)[1]; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
__st64($__astroPHP_M, $t136, $t137);
$t138 = $l2 + 16; if ($t138 < 0 || $t138 + 8 > $__astroPHP_N) __oob($t138);
$t139 = $l0; $t140 = unpack('P', $__astroPHP_M, $t138)[1]; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
__st64($__astroPHP_M, $t139, $t140);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
