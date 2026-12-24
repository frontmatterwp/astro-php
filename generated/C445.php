<?php
namespace AstroPHP\Internal\Generated;
final class C445 {
public static function f445($l0, $l1) {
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
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l2 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 60; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 2);
if ($t1) { break 1; }
$t2 = $l1 + 40; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 100; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1 + 32; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l2 + 92; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
break 2;
} while (false);
$t8 = $l2 + 100; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
do {
$t10 = $l2 + 100; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l3 === 0);
if ($t11) { break 1; }
$t12 = $l2 + 104; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 125; $t14 = 0; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l2 + 92; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l2 + 116; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l1 + 72; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 124; $t20 = ord($__astroPHP_M[$t18]); if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l1; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 108; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
C441::f441($l0, $l3, $l4, ($l2 + 108) & 0xFFFFFFFF);
} while (false);
do {
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l3 = ord($__astroPHP_M[$t24]);
$t25 = ($l3 === 31);
if ($t25) { break 1; }
$t26 = $l2 + 120; $t27 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t28 = $l2 + 112; $t29 = $l4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 108; $t31 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 116; $t33 = ($l2 + 92) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
do {
$t34 = ($l3 !== 32);
if ($t34) { break 1; }
$t35 = $l1 + 12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
C1615::f1615(($l2 + 80) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t35)[1]) + 8) & 0xFFFFFFFF);
$t36 = $l2 + 84; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l3 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l3 === 0);
if ($t37) { break 2; }
$l3 = __mul32($l3, 36);
$t38 = $l2 + 80; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l4 = ((unpack('V', $__astroPHP_M, $t38)[1]) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C418::f418($l4, ($l2 + 108) & 0xFFFFFFFF);
$l5 = ($l3 + 4294967260) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = ($l4 + 36) & 0xFFFFFFFF;
$t39 = $l5;
if ($t39) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = C1581::f1581($l4);
$l3 = $t40;
$t41 = ($l3 === 0);
if ($t41) { break 1; }
C419::f419(($l2 + 108) & 0xFFFFFFFF, $l3);
} while (false);
C1615::f1615(($l2 + 72) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
do {
do {
$t42 = $l2 + 76; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l4 === 0);
if ($t43) { break 1; }
$t44 = $l2 + 72; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l3 = unpack('V', $__astroPHP_M, $t44)[1];
$l4 = __mul32($l4, 88);
$l6 = ($l3 + $l4) & 0xFFFFFFFF;
$l5 = $l4;
$l4 = $l3;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l8 = $l8;
$l9 = $l9;
$l10 = $l10;
$l11 = $l11;
$l12 = $l12;
$l13 = $l13;
$l14 = $l14;
$l15 = $l15;
$l16 = $l16;
$l17 = $l18;
$l4 = $l4;
$l19 = $l5;
$l18 = $l3;
$l5 = ($l18 + 44) & 0xFFFFFFFF;
C1576::f1576(($l2 + 64) & 0xFFFFFFFF, $l5);
$t45 = $l2 + 68; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l20 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l2 + 64; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l21 = unpack('V', $__astroPHP_M, $t46)[1];
C1591::f1591(($l2 + 56) & 0xFFFFFFFF, $l5);
$t47 = $l2 + 60; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l22 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l2 + 56; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l23 = unpack('V', $__astroPHP_M, $t48)[1];
do {
do {
$t49 = $l2 + 100; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = unpack('V', $__astroPHP_M, $t49)[1];
if ($t50) { break 1; }
$l3 = $l7;
$l8 = $l8;
$l9 = $l9;
$l10 = $l10;
$l7 = 3;
break 2;
} while (false);
$l3 = ($l18 + 8) & 0xFFFFFFFF;
C1576::f1576(($l2 + 48) & 0xFFFFFFFF, $l3);
$t51 = $l2 + 52; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l10 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l2 + 48; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l9 = unpack('V', $__astroPHP_M, $t52)[1];
C1591::f1591(($l2 + 40) & 0xFFFFFFFF, $l3);
$t53 = $l2 + 40; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l3 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l2 + 44; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l8 = unpack('V', $__astroPHP_M, $t54)[1];
$l9 = $l9;
$l10 = $l10;
$l7 = 0;
} while (false);
$l24 = $l7;
$l10 = $l10;
$l9 = $l9;
$l8 = $l8;
$l7 = $l3;
$l3 = $l11;
$l12 = $l12;
$l13 = $l13;
$l14 = $l14;
$l11 = 2;
do {
$t55 = $l2 + 100; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = unpack('V', $__astroPHP_M, $t55)[1];
if ($t56) { break 1; }
$l3 = ($l18 + 8) & 0xFFFFFFFF;
C1576::f1576(($l2 + 32) & 0xFFFFFFFF, $l3);
$t57 = $l2 + 36; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l14 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l2 + 32; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l13 = unpack('V', $__astroPHP_M, $t58)[1];
C1591::f1591(($l2 + 24) & 0xFFFFFFFF, $l3);
$t59 = $l2 + 24; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l3 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l2 + 28; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l12 = unpack('V', $__astroPHP_M, $t60)[1];
$l13 = $l13;
$l14 = $l14;
$l11 = 0;
} while (false);
$l25 = $l11;
$l14 = $l14;
$l13 = $l13;
$l12 = $l12;
$l11 = $l3;
$t61 = (($l4 + 4) & 0xFFFFFFFF); if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l26 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l27 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l1 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l28 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l1; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l29 = unpack('V', $__astroPHP_M, $t64)[1];
do {
do {
$t65 = $l2 + 100; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l18 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l18;
if ($t66) { break 1; }
$l3 = $l15;
$l16 = $l16;
$l15 = 0;
$l18 = $l17;
break 2;
} while (false);
$t67 = $l2 + 92; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l3 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l2 + 96; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l16 = unpack('V', $__astroPHP_M, $t68)[1];
$l15 = $l18;
$t69 = $l2 + 104; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l18 = unpack('V', $__astroPHP_M, $t69)[1];
} while (false);
$l18 = $l18;
$l17 = $l15;
$l16 = $l16;
$l15 = $l3;
$l3 = 1;
do {
$t70 = (($l4 + 84) & 0xFFFFFFFF); if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$t71 = ord($__astroPHP_M[$t70]);
if ($t71) { break 1; }
$t72 = $l1 + 72; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$l3 = ord($__astroPHP_M[$t72]);
} while (false);
$l30 = $l3;
do {
$t73 = $l0 + 4; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l0 + 8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l3 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ((unpack('V', $__astroPHP_M, $t73)[1]) !== $l3);
if ($t75) { break 1; }
$t76 = C423::f423($l0, $l3, 1);
$l3 = $t76 & 255;
$t77 = ($l3 !== 2);
if ($t77) { break 4; }
} while (false);
$t78 = $l0; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = $l0 + 4; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l31 = unpack('V', $__astroPHP_M, $t79)[1];
$l3 = ((unpack('V', $__astroPHP_M, $t78)[1]) + (__mul32($l31, 96))) & 0xFFFFFFFF;
$t80 = $l3 + 92; $t81 = $l30; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$t82 = $l3 + 88; $t83 = $l14; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l3 + 84; $t85 = $l13; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l3 + 80; $t87 = $l12; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l3 + 76; $t89 = $l11; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l3 + 72; $t91 = $l25; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255);
$t92 = $l3 + 68; $t93 = $l20; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l3 + 64; $t95 = $l21; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l3 + 60; $t97 = $l22; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l3 + 56; $t99 = $l23; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 52; $t101 = 0; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
$t102 = $l3 + 48; $t103 = $l10; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 44; $t105 = $l9; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l3 + 40; $t107 = $l8; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l3 + 36; $t109 = $l7; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l3 + 32; $t111 = $l24; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
$t112 = $l3 + 28; $t113 = $l18; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l3 + 24; $t115 = $l17; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l3 + 20; $t117 = $l16; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l3 + 16; $t119 = $l15; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l3 + 12; $t121 = $l28; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l3 + 8; $t123 = $l29; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l3 + 4; $t125 = $l26; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l3; $t127 = $l27; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l0 + 4; $t129 = ($l31 + 1) & 0xFFFFFFFF; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
C1576::f1576(($l2 + 16) & 0xFFFFFFFF, $l5);
$t130 = $l2 + 20; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l3 = unpack('V', $__astroPHP_M, $t130)[1];
$t131 = $l2 + 16; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l20 = unpack('V', $__astroPHP_M, $t131)[1];
C1591::f1591(($l2 + 8) & 0xFFFFFFFF, $l5);
$t132 = $l2 + 8; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = $l2 + 12; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
C424::f424($l0, $l20, $l3, unpack('V', $__astroPHP_M, $t132)[1], unpack('V', $__astroPHP_M, $t133)[1]);
$l19 = ($l19 + 4294967208) & 0xFFFFFFFF;
$l5 = $l19;
$l3 = ($l4 + 88) & 0xFFFFFFFF;
$l4 = $l3;
$l3 = (($l3 === $l6)) ? 0 : $l3;
$l18 = $l18;
$l16 = $l16;
$l15 = $l15;
$l14 = $l14;
$l13 = $l13;
$l12 = $l12;
$l11 = $l11;
$l10 = $l10;
$l9 = $l9;
$l8 = $l8;
$l7 = $l7;
$t134 = $l19;
if ($t134) { continue 1; }
break;
}
} while (false);
$t135 = $l0 + 176; $t136 = 1; if ($t135 < 0 || $t135 + 1 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255);
$__astroPHP_G0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l3 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
