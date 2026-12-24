<?php
namespace AstroPHP\Internal\Generated;
final class C544 {
public static function f544($l0, $l1, $l2, $l3, $l4) {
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l5 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t1) { break 1; }
$t2 = $l0 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (((ord($__astroPHP_M[$t2])) & 1) === 0);
if ($t3) { break 1; }
$t4 = $l0 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l22 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l0, ($l22 & 0xFFFFFFFF), ((__shru64($l22, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l0 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l5 + 48) & 0xFFFFFFFF, $l0);
$t8 = $l5 + 48; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l22 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l5 + 56; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 288; $t13 = $l22; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
do {
$t14 = $l2;
if ($t14) { break 1; }
$l1 = $l1;
break 2;
} while (false);
C1615::f1615(($l5 + 8) & 0xFFFFFFFF, $l4);
do {
$t15 = $l5 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = unpack('V', $__astroPHP_M, $t15)[1];
if ($t16) { break 1; }
$l1 = $l1;
break 2;
} while (false);
$l1 = $l1;
$t17 = $l5 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l6 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l6 === 0);
if ($t18) { break 1; }
$t19 = $l6; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
} while (false);
$l7 = $l1;
do {
do {
do {
do {
$t20 = $l0 + 296; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l1 = ord($__astroPHP_M[$t20]);
$t21 = (((($l1 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t21) { break 1; }
$t22 = C212::f212($l1);
$t23 = ($t22 === 0);
if ($t23) { break 2; }
} while (false);
$l1 = $l1 & 255;
$t24 = ($l1 === 5);
if ($t24) { break 2; }
$t25 = ($l1 === 88);
if ($t25) { break 2; }
$l1 = 0;
break 3;
} while (false);
$t26 = (($l1 & 255) !== 80);
if ($t26) { break 1; }
$l1 = 0;
break 2;
} while (false);
C537::f537(($l5 + 16) & 0xFFFFFFFF, $l0);
$t27 = $l5 + 24; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l5 + 16; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l22 = unpack('P', $__astroPHP_M, $t28)[1];
} while (false);
$l22 = $l22;
$l8 = $l1;
$l1 = 0;
do {
$t29 = $l0 + 552; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ((ord($__astroPHP_M[$t29])) !== 1);
if ($t30) { break 1; }
C611::f611($l5, $l0);
$t31 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = unpack('V', $__astroPHP_M, $t31)[1];
} while (false);
$l9 = $l1;
C618::f618(($l5 + 48) & 0xFFFFFFFF, $l0);
$t32 = $l5 + 84; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l10 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l5 + 80; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l11 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l5 + 76; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l12 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l5 + 72; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l13 = unpack('V', $__astroPHP_M, $t35)[1];
do {
do {
$t36 = $l5 + 48; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l1;
if ($t37) { break 1; }
$l6 = 255;
$l14 = 0;
$l15 = 0;
break 2;
} while (false);
$l6 = 255;
$l14 = 0;
$l15 = 0;
$t38 = $l5 + 52; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l16 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l16 === 0);
if ($t39) { break 1; }
$t40 = $l1 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l17 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l1 + 12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l18 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l1 + 8; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$l19 = ord($__astroPHP_M[$t42]);
do {
$l6 = ((__mul32($l16, 24)) + 4294967272) & 0xFFFFFFFF;
$t43 = ($l6 === 0);
if ($t43) { break 1; }
__copy($__astroPHP_M, $l1, ($l1 + 24) & 0xFFFFFFFF, $l6);
} while (false);
$l20 = ($l0 + 320) & 0xFFFFFFFF;
$l14 = ($l1 + $l6) & 0xFFFFFFFF;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l16 = $l15;
$l15 = $l6;
do {
do {
$l1 = $l1;
$t44 = ($l1 !== $l14);
if ($t44) { break 1; }
$l6 = $l1;
$l15 = $l15;
$l16 = $l16;
$l1 = 1;
break 2;
} while (false);
$l6 = ($l1 + 24) & 0xFFFFFFFF;
$t45 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l15 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l16 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l1 + 8; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l1 = (int)(((ord($__astroPHP_M[$t47])) === 255));
} while (false);
$l16 = $l16;
$l15 = $l15;
$l6 = $l6;
do {
do {
$t48 = ($l1 === 0);
if ($t48) { break 1; }
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l6;
$t49 = ($l1 === $l14);
if ($t49) { break 3; }
$l6 = ($l1 + 24) & 0xFFFFFFFF;
$t50 = (($l1 + 8) & 0xFFFFFFFF); if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$t51 = ((ord($__astroPHP_M[$t50])) !== 255);
if ($t51) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t52 = C619::f619($l15, $l16);
$l21 = $t52;
do {
$t53 = $l0 + 328; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l1 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l0 + 320; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l1 !== (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
C201::f201($l20);
} while (false);
$t56 = $l0 + 324; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = (((unpack('V', $__astroPHP_M, $t56)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t58 = $l21; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l0 + 328; $t60 = ($l1 + 1) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$l1 = $l6;
$l6 = $l15;
$l15 = $l16;
continue 2;
} while (false);
break;
}
$l6 = $l19;
$l14 = $l18;
$l15 = $l17;
} while (false);
$l16 = $l15;
$l17 = $l14;
$l18 = $l6;
$t61 = $l0 + 288; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l14 = unpack('V', $__astroPHP_M, $t61)[1];
C194::f194(($l5 + 48) & 0xFFFFFFFF, $l0, 109, 132);
$t62 = $l0 + 548; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l15 = unpack('V', $__astroPHP_M, $t62)[1];
do {
do {
$t63 = $l0 + 544; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l20 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l20 + 8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l6 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l6 + 16; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l19 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ($l19 >= 28);
if ($t66) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l19 = (($l19 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t67 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ($l19 < (unpack('V', $__astroPHP_M, $t67)[1]));
if ($t68) { break 1; }
$t69 = $l6 + 16; $t70 = $l19; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l1 = $l19;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t71 = $l6;
if ($t71) { break 1; }
$t72 = C1786::f1786($l20, 4, 28);
$l1 = $t72;
} while (false);
do {
$l6 = $l1;
$t73 = ($l6 === 0);
if ($t73) { break 1; }
$t74 = $l6 + 4; $t75 = $l15; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l6; $t77 = $l14; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l6 + 24; $t79 = 4294967295; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l5 + 48; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l6 + 8; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$t83 = $l5 + 56; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = $l6 + 16; $t85 = unpack('P', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
do {
$t86 = $l3 + 16; if ($t86 < 0 || $t86 + 2 > $__astroPHP_N) __oob($t86);
$l14 = (ord($__astroPHP_M[$t86]) | (ord($__astroPHP_M[$t86 + 1]) << 8));
$t87 = (($l14 & 61374) === 0);
if ($t87) { break 1; }
C401::f401($l0, $l3, 65, 1);
} while (false);
$t88 = $l0 + 544; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l1 = unpack('V', $__astroPHP_M, $t88)[1];
$l15 = $l13;
$l3 = $l12;
$l11 = $l11;
$l10 = $l10;
do {
$t89 = $l13;
if ($t89) { break 1; }
$l15 = 4;
$l3 = 0;
$l11 = 0;
$l10 = $l1;
} while (false);
$l10 = $l10;
$l11 = $l11;
$l3 = $l3;
$l15 = $l15;
$t90 = $l0 + 548; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l12 = unpack('V', $__astroPHP_M, $t90)[1];
do {
do {
$t91 = $l1 + 8; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l13 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = $l13 + 16; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l19 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = ($l19 >= 100);
if ($t93) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l19 = (($l19 + 4294967196) & 0xFFFFFFFF) & 4294967292;
$t94 = $l13; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = ($l19 < (unpack('V', $__astroPHP_M, $t94)[1]));
if ($t95) { break 1; }
$t96 = $l13 + 16; $t97 = $l19; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$l0 = $l19;
} while (false);
$l13 = $l0;
$l0 = $l13;
do {
$t98 = $l13;
if ($t98) { break 1; }
$t99 = C1786::f1786($l1, 4, 100);
$l0 = $t99;
} while (false);
$l1 = $l0;
$t100 = ($l1 === 0);
if ($t100) { break 1; }
$t101 = $l1 + 4; $t102 = $l12; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l1; $t104 = $l7; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l4 + 8; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
$t106 = $l1 + 16; $t107 = unpack('P', $__astroPHP_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
__st64($__astroPHP_M, $t106, $t107);
$t108 = $l4; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
$t109 = $l1 + 8; $t110 = unpack('P', $__astroPHP_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
__st64($__astroPHP_M, $t109, $t110);
$t111 = $l1 + 24; $t112 = $l22; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
$t113 = $l1 + 32; $t114 = $l8; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l1 + 98; $t116 = $l14 & 1; if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255);
$t117 = $l1 + 97; $t118 = ($l14 >> (6 & 31)) & 1; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255);
$t119 = $l1 + 96; $t120 = $l2; if ($t119 < 0 || $t119 + 1 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255);
$t121 = $l1 + 88; $t122 = 4294967295; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
__st64($__astroPHP_M, $t121, $t122);
$t123 = $l1 + 84; $t124 = $l6; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l1 + 80; $t126 = $l10; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l1 + 76; $t128 = $l11; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l1 + 72; $t130 = $l3; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l1 + 68; $t132 = $l15; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l1 + 64; $t134 = $l16; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l1 + 60; $t136 = $l17; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l1 + 56; $t138 = $l18; if ($t137 < 0 || $t137 + 1 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255);
$t139 = $l1 + 52; $t140 = $l9; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l5 + 28; if ($t141 < 0 || $t141 + 8 > $__astroPHP_N) __oob($t141);
$t142 = $l1 + 36; $t143 = unpack('P', $__astroPHP_M, $t141)[1]; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
__st64($__astroPHP_M, $t142, $t143);
$t144 = $l5 + 36; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
$t145 = $l1 + 44; $t146 = unpack('P', $__astroPHP_M, $t144)[1]; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
__st64($__astroPHP_M, $t145, $t146);
$__astroPHP_G0 = ($l5 + 96) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
