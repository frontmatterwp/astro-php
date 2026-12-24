<?php
namespace AstroPHP\Internal\Generated;
final class C911 {
public static function f911($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l3 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 64; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 56; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 68; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
$t7 = $l1 + 312; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = unpack('V', $__astroPHP_M, $t7)[1];
if ($t8) { break 1; }
$l4 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l13 = unpack('P', $__astroPHP_M, $t9)[1];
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
do {
$t10 = $l1 + 296; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l5 = ((unpack('P', $__astroPHP_M, $t10)[1]) & 0xFFFFFFFF);
$l6 = $l5 & 255;
$t11 = ($l6 + 4294967189) & 0xFFFFFFFF;
if ($t11 === 0) { break 3; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 4; } else { break 1; }
} while (false);
$t12 = ($l6 === 167);
if ($t12) { break 4; }
} while (false);
$t13 = $l3 + 64; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3 + 56; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
C142::f142(($l0 + 16) & 0xFFFFFFFF, $l1);
break 22;
} while (false);
$l6 = ($l13 & 0xFFFFFFFF);
do {
$t19 = (((($l5 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t19) { break 1; }
$t20 = $l1 + 298; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = (((ord($__astroPHP_M[$t20])) & 1) === 0);
if ($t21) { break 1; }
C150::f150($l1, $l6, ((__shru64($l13, 32)) & 0xFFFFFFFF));
} while (false);
$t22 = $l1 + 292; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 548; $t24 = unpack('V', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t25 = $l3 + 80; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l13 = unpack('P', $__astroPHP_M, $t25)[1];
$t26 = $l3 + 88; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l14 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 296; $t28 = $l14; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l1 + 288; $t30 = $l13; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$l5 = ($l14 & 0xFFFFFFFF);
$l7 = $l5 & 255;
$t31 = ($l7 === 130);
if ($t31) { break 3; }
$t32 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) >= 88);
if ($t32) { break 4; }
do {
$l5 = ($l13 & 0xFFFFFFFF);
$t33 = ((((((__shru64($l13, 32)) & 0xFFFFFFFF)) - $l5) & 0xFFFFFFFF) !== 6);
if ($t33) { break 1; }
$t34 = $l1 + 304; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l5 = ((unpack('V', $__astroPHP_M, $t34)[1]) + $l5) & 0xFFFFFFFF;
$t35 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = (($l5 + 4) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 2 > $__astroPHP_N) __oob($t36);
$t37 = ((((unpack('V', $__astroPHP_M, $t35)[1]) ^ 1769104243) | (((ord($__astroPHP_M[$t36]) | (ord($__astroPHP_M[$t36 + 1]) << 8))) ^ 29808)) === 0);
if ($t37) { break 7; }
} while (false);
$t38 = C460::f460($l1, $l6, 1);
$l5 = $t38;
$t39 = $l3 + 60; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l3 + 64; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l6 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ((unpack('V', $__astroPHP_M, $t39)[1]) !== $l6);
if ($t41) { break 5; }
$t42 = C153::f153(($l3 + 56) & 0xFFFFFFFF, $l6, 1);
$l6 = $t42 & 255;
$t43 = ($l6 === 2);
if ($t43) { break 5; }
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l13 & 0xFFFFFFFF);
do {
$t44 = (((($l5 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t44) { break 1; }
$t45 = $l1 + 298; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = (((ord($__astroPHP_M[$t45])) & 1) === 0);
if ($t46) { break 1; }
C150::f150($l1, $l6, ((__shru64($l13, 32)) & 0xFFFFFFFF));
} while (false);
$t47 = $l1 + 292; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 548; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t50 = $l3 + 80; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l13 = unpack('P', $__astroPHP_M, $t50)[1];
$t51 = $l3 + 88; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$l14 = unpack('P', $__astroPHP_M, $t51)[1];
$t52 = $l1 + 296; $t53 = $l14; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 288; $t55 = $l13; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = (((($l14 & 0xFFFFFFFF)) & 255) !== 102);
if ($t56) { break 6; }
$t57 = $l1 + 548; $t58 = __shru64($l13, 32); if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t59 = $l3 + 80; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$l13 = unpack('P', $__astroPHP_M, $t59)[1];
$t60 = $l3 + 88; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l1 + 296; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l1 + 288; $t64 = $l13; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
C451::f451(($l3 + 48) & 0xFFFFFFFF, $l1);
$t65 = $l3 + 52; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l8 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l3 + 48; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$l9 = ord($__astroPHP_M[$t66]);
C452::f452($l1, 132);
$t67 = $l1 + 548; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l10 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l1 + 544; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l11 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = $l11 + 8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l7 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = $l7 + 16; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l12 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = ($l12 >= 20);
if ($t71) { break 7; }
$l5 = 0;
break 8;
} while (false);
$t72 = C453::f453($l1);
$l6 = $t72;
do {
$t73 = $l3 + 60; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l3 + 64; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l7 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ((unpack('V', $__astroPHP_M, $t73)[1]) === $l7);
if ($t75) { break 1; }
$l5 = 0;
$l6 = $l6;
break 16;
} while (false);
$l5 = 0;
$l6 = $l6;
$t76 = C153::f153(($l3 + 56) & 0xFFFFFFFF, $l7, 1);
$l7 = $t76 & 255;
$t77 = ($l7 === 2);
if ($t77) { break 15; }
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = C454::f454($l1, $l6, 1);
$l5 = $t78;
do {
$t79 = $l3 + 60; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = $l3 + 64; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l6 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = ((unpack('V', $__astroPHP_M, $t79)[1]) !== $l6);
if ($t81) { break 1; }
$t82 = C153::f153(($l3 + 56) & 0xFFFFFFFF, $l6, 1);
$l6 = $t82 & 255;
$t83 = ($l6 !== 2);
if ($t83) { break 9; }
} while (false);
$t84 = $l3 + 56; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l3 + 60; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l6 = unpack('V', $__astroPHP_M, $t85)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t84)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t86 = $l7 + 4; $t87 = $l5; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l7; $t89 = 2; if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255);
$t90 = $l3 + 60; $t91 = ($l6 + 1) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
break 15;
} while (false);
do {
$t92 = ($l7 === 96);
if ($t92) { break 1; }
do {
$t93 = ($l7 === 141);
if ($t93) { break 1; }
$t94 = $l3 + 64; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
$t95 = $l0 + 8; $t96 = unpack('P', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$t97 = $l3 + 56; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$t98 = $l0; $t99 = unpack('P', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
C142::f142(($l0 + 16) & 0xFFFFFFFF, $l1);
break 19;
} while (false);
$t100 = $l1 + 292; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = $l1 + 548; $t102 = unpack('V', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t103 = $l3 + 80; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$l13 = unpack('P', $__astroPHP_M, $t103)[1];
$t104 = $l3 + 88; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$t105 = $l1 + 296; $t106 = unpack('P', $__astroPHP_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
$t107 = $l1 + 288; $t108 = $l13; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
C913::f913(($l3 + 80) & 0xFFFFFFFF, $l1, $l6, $l2);
$t109 = $l3 + 80; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = ((unpack('V', $__astroPHP_M, $t109)[1]) === 1);
if ($t110) { break 13; }
$t111 = $l3 + 84; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l5 = ((unpack('V', $__astroPHP_M, $t111)[1]) + 8) & 0xFFFFFFFF;
C1504::f1504(($l3 + 40) & 0xFFFFFFFF, $l5);
$t112 = $l3 + 40; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l3 + 44; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = $l1 + 304; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l1 + 308; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
C1741::f1741(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t112)[1], unpack('V', $__astroPHP_M, $t113)[1], unpack('V', $__astroPHP_M, $t114)[1], unpack('V', $__astroPHP_M, $t115)[1]);
$t116 = $l3 + 36; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l6 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = $l3 + 76; $t118 = $l6; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l3 + 32; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l7 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = $l3 + 72; $t121 = $l7; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l1 + 348; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = $l1 + 352; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$t124 = C1797::f1797(($l3 + 72) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t122)[1], unpack('V', $__astroPHP_M, $t123)[1]);
$t125 = $t124;
if ($t125) { break 13; }
C1504::f1504(($l3 + 24) & 0xFFFFFFFF, $l5);
$t126 = $l3 + 24; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = $l3 + 28; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$t128 = C921::f921(unpack('V', $__astroPHP_M, $t126)[1], unpack('V', $__astroPHP_M, $t127)[1], $l7, $l6);
$l6 = $t128;
do {
$t129 = $l1 + 328; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l5 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l1 + 320; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = ($l5 !== (unpack('V', $__astroPHP_M, $t130)[1]));
if ($t131) { break 1; }
C201::f201($l4);
} while (false);
$t132 = $l1 + 324; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = (((unpack('V', $__astroPHP_M, $t132)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t134 = $l6; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l1 + 328; $t136 = ($l5 + 1) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
break 15;
} while (false);
C916::f916(($l3 + 16) & 0xFFFFFFFF, $l1, $l6);
$t137 = $l3 + 16; if ($t137 < 0 || $t137 + 1 > $__astroPHP_N) __oob($t137);
$l5 = ord($__astroPHP_M[$t137]);
$t138 = ($l5 === 255);
if ($t138) { break 6; }
$t139 = $l3 + 20; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l6 = unpack('V', $__astroPHP_M, $t139)[1];
do {
$t140 = $l3 + 60; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$t141 = $l3 + 64; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l7 = unpack('V', $__astroPHP_M, $t141)[1];
$t142 = ((unpack('V', $__astroPHP_M, $t140)[1]) !== $l7);
if ($t142) { break 1; }
$t143 = C153::f153(($l3 + 56) & 0xFFFFFFFF, $l7, 1);
$l7 = $t143 & 255;
$t144 = ($l7 !== 2);
if ($t144) { break 9; }
} while (false);
$t145 = $l3 + 56; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = $l3 + 60; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l7 = unpack('V', $__astroPHP_M, $t146)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t145)[1]) + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t147 = $l8 + 4; $t148 = $l6; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l8; $t150 = $l5; if ($t149 < 0 || $t149 + 1 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255);
$t151 = $l3 + 60; $t152 = ($l7 + 1) & 0xFFFFFFFF; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
break 14;
} while (false);
$t153 = $l3 + 56; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$t154 = $l3 + 60; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l6 = unpack('V', $__astroPHP_M, $t154)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t153)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t155 = $l7 + 4; $t156 = $l5; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l7; $t158 = 1; if ($t157 < 0 || $t157 + 1 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255);
$t159 = $l3 + 60; $t160 = ($l6 + 1) & 0xFFFFFFFF; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
break 13;
} while (false);
C915::f915(($l3 + 8) & 0xFFFFFFFF, $l1, $l6, 1);
$t161 = $l3 + 12; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l5 = unpack('V', $__astroPHP_M, $t161)[1];
do {
$t162 = $l3 + 60; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$t163 = $l3 + 64; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$l6 = unpack('V', $__astroPHP_M, $t163)[1];
$t164 = ((unpack('V', $__astroPHP_M, $t162)[1]) !== $l6);
if ($t164) { break 1; }
$t165 = C153::f153(($l3 + 56) & 0xFFFFFFFF, $l6, 1);
$l6 = $t165 & 255;
$t166 = ($l6 !== 2);
if ($t166) { break 8; }
} while (false);
$t167 = $l3 + 56; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$t168 = $l3 + 60; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l6 = unpack('V', $__astroPHP_M, $t168)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t167)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t169 = $l7 + 4; $t170 = $l5; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l7; $t172 = 1; if ($t171 < 0 || $t171 + 1 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255);
$t173 = $l3 + 60; $t174 = ($l6 + 1) & 0xFFFFFFFF; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
break 12;
} while (false);
$t175 = C456::f456($l1, $l6, 1);
$l6 = $t175;
do {
$t176 = $l3 + 60; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$t177 = $l3 + 64; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l7 = unpack('V', $__astroPHP_M, $t177)[1];
$t178 = ((unpack('V', $__astroPHP_M, $t176)[1]) === $l7);
if ($t178) { break 1; }
$l5 = 3;
$l6 = $l6;
break 11;
} while (false);
$l5 = 3;
$l6 = $l6;
$t179 = C153::f153(($l3 + 56) & 0xFFFFFFFF, $l7, 1);
$l7 = $t179 & 255;
$t180 = ($l7 === 2);
if ($t180) { break 10; }
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
$l12 = (($l12 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t181 = $l7; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$t182 = ($l12 < (unpack('V', $__astroPHP_M, $t181)[1]));
if ($t182) { break 1; }
$t183 = $l7 + 16; $t184 = $l12; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$l5 = $l12;
} while (false);
$l7 = $l5;
$l5 = $l7;
do {
$t185 = $l7;
if ($t185) { break 1; }
$t186 = C1786::f1786($l11, 4, 20);
$l5 = $t186;
} while (false);
$l5 = $l5;
$t187 = ($l5 === 0);
if ($t187) { break 5; }
$t188 = $l5 + 8; $t189 = $l9; if ($t188 < 0 || $t188 + 1 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255);
$t190 = $l5 + 4; $t191 = $l10; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l5; $t193 = $l6; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255); $__astroPHP_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroPHP_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroPHP_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l5 + 16; $t195 = 4294967295; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255); $__astroPHP_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroPHP_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroPHP_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l5 + 12; $t197 = $l8; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroPHP_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroPHP_M[$t196 + 3] = chr(($t197 >> 24) & 255);
do {
$t198 = $l3 + 60; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$t199 = $l3 + 64; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$l6 = unpack('V', $__astroPHP_M, $t199)[1];
$t200 = ((unpack('V', $__astroPHP_M, $t198)[1]) !== $l6);
if ($t200) { break 1; }
$t201 = C153::f153(($l3 + 56) & 0xFFFFFFFF, $l6, 1);
$l6 = $t201 & 255;
$t202 = ($l6 !== 2);
if ($t202) { break 7; }
} while (false);
$t203 = $l3 + 56; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$t204 = $l3 + 60; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$l6 = unpack('V', $__astroPHP_M, $t204)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t203)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t205 = $l7 + 4; $t206 = $l5; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l7; $t208 = 4; if ($t207 < 0 || $t207 + 1 > $__astroPHP_N) __oob($t207);
$__astroPHP_M[$t207] = chr($t208 & 255);
$t209 = $l3 + 60; $t210 = ($l6 + 1) & 0xFFFFFFFF; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$__astroPHP_M[$t209] = chr($t210 & 255); $__astroPHP_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroPHP_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroPHP_M[$t209 + 3] = chr(($t210 >> 24) & 255);
break 9;
} while (false);
$t211 = $l3 + 64; if ($t211 < 0 || $t211 + 8 > $__astroPHP_N) __oob($t211);
$t212 = $l0 + 8; $t213 = unpack('P', $__astroPHP_M, $t211)[1]; if ($t212 < 0 || $t212 + 8 > $__astroPHP_N) __oob($t212);
__st64($__astroPHP_M, $t212, $t213);
$t214 = $l3 + 56; if ($t214 < 0 || $t214 + 8 > $__astroPHP_N) __oob($t214);
$t215 = $l0; $t216 = unpack('P', $__astroPHP_M, $t214)[1]; if ($t215 < 0 || $t215 + 8 > $__astroPHP_N) __oob($t215);
__st64($__astroPHP_M, $t215, $t216);
C142::f142(($l0 + 16) & 0xFFFFFFFF, $l1);
break 11;
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t217 = $l3 + 64; if ($t217 < 0 || $t217 + 8 > $__astroPHP_N) __oob($t217);
$t218 = $l0 + 8; $t219 = unpack('P', $__astroPHP_M, $t217)[1]; if ($t218 < 0 || $t218 + 8 > $__astroPHP_N) __oob($t218);
__st64($__astroPHP_M, $t218, $t219);
$t220 = $l3 + 56; if ($t220 < 0 || $t220 + 8 > $__astroPHP_N) __oob($t220);
$t221 = $l0; $t222 = unpack('P', $__astroPHP_M, $t220)[1]; if ($t221 < 0 || $t221 + 8 > $__astroPHP_N) __oob($t221);
__st64($__astroPHP_M, $t221, $t222);
$t223 = $l3 + 80; if ($t223 < 0 || $t223 + 8 > $__astroPHP_N) __oob($t223);
$t224 = $l0 + 16; $t225 = unpack('P', $__astroPHP_M, $t223)[1]; if ($t224 < 0 || $t224 + 8 > $__astroPHP_N) __oob($t224);
__st64($__astroPHP_M, $t224, $t225);
$t226 = $l3 + 88; if ($t226 < 0 || $t226 + 8 > $__astroPHP_N) __oob($t226);
$t227 = $l0 + 24; $t228 = unpack('P', $__astroPHP_M, $t226)[1]; if ($t227 < 0 || $t227 + 8 > $__astroPHP_N) __oob($t227);
__st64($__astroPHP_M, $t227, $t228);
break 5;
} while (false);
$t229 = $l3 + 56; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$t230 = $l3 + 60; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$l7 = unpack('V', $__astroPHP_M, $t230)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t229)[1]) + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t231 = $l8 + 4; $t232 = $l6; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$__astroPHP_M[$t231] = chr($t232 & 255); $__astroPHP_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroPHP_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroPHP_M[$t231 + 3] = chr(($t232 >> 24) & 255);
$t233 = $l8; $t234 = $l5; if ($t233 < 0 || $t233 + 1 > $__astroPHP_N) __oob($t233);
$__astroPHP_M[$t233] = chr($t234 & 255);
$t235 = $l3 + 60; $t236 = ($l7 + 1) & 0xFFFFFFFF; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$__astroPHP_M[$t235] = chr($t236 & 255); $__astroPHP_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroPHP_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroPHP_M[$t235 + 3] = chr(($t236 >> 24) & 255);
} while (false);
$t237 = $l1 + 312; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$t238 = ((unpack('V', $__astroPHP_M, $t237)[1]) === 0);
if ($t238) { continue 1; }
break;
}
} while (false);
$t239 = $l3 + 56; if ($t239 < 0 || $t239 + 8 > $__astroPHP_N) __oob($t239);
$t240 = $l0; $t241 = unpack('P', $__astroPHP_M, $t239)[1]; if ($t240 < 0 || $t240 + 8 > $__astroPHP_N) __oob($t240);
__st64($__astroPHP_M, $t240, $t241);
$t242 = $l3 + 64; if ($t242 < 0 || $t242 + 8 > $__astroPHP_N) __oob($t242);
$t243 = $l0 + 8; $t244 = unpack('P', $__astroPHP_M, $t242)[1]; if ($t243 < 0 || $t243 + 8 > $__astroPHP_N) __oob($t243);
__st64($__astroPHP_M, $t243, $t244);
$t245 = $l0 + 28; $t246 = 4294967295; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$__astroPHP_M[$t245] = chr($t246 & 255); $__astroPHP_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroPHP_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroPHP_M[$t245 + 3] = chr(($t246 >> 24) & 255);
$t247 = $l0 + 16; $t248 = 1; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$t249 = $l1 + 288; if ($t249 < 0 || $t249 + 8 > $__astroPHP_N) __oob($t249);
$l13 = unpack('P', $__astroPHP_M, $t249)[1];
$t250 = $l0 + 20; $t251 = $l13; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$__astroPHP_M[$t250] = chr($t251 & 255); $__astroPHP_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroPHP_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroPHP_M[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l0 + 24; $t253 = __shru64($l13, 32); if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$__astroPHP_M[$t252] = chr($t253 & 255); $__astroPHP_M[$t252 + 1] = chr(($t253 >> 8) & 255); $__astroPHP_M[$t252 + 2] = chr(($t253 >> 16) & 255); $__astroPHP_M[$t252 + 3] = chr(($t253 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
