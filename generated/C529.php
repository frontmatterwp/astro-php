<?php
namespace AstroPHP\Internal\Generated;
final class C529 {
public static function f529($l0, $l1, $l2) {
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
$l15 = 0;
$l16 = 0;
$l3 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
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
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l15 = unpack('P', $__astroPHP_M, $t0)[1];
$l4 = ($l15 & 0xFFFFFFFF);
$l5 = (($l4 + 94) & 0xFFFFFFFF) & 255;
$t1 = ($l5 >= 4);
if ($t1) { break 1; }
$t2 = $l1 + 308; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 304; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l16 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l5 + 1101592; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l8 = ord($__astroPHP_M[$t5]);
$l9 = ((((__shru64($l16, 32)) & 0xFFFFFFFF)) - $l8) & 0xFFFFFFFF;
$l10 = ($l16 & 0xFFFFFFFF);
$l5 = ($l10 + 1) & 0xFFFFFFFF;
$t6 = ($l9 < $l5);
if ($t6) { break 5; }
$t7 = ($l9 > $l6);
if ($t7) { break 5; }
$t8 = ($l5 === $l6);
if ($t8) { break 4; }
$t9 = $l5;
if ($t9) { break 2; }
break 3;
} while (false);
C1867::f1867(1078912, 40, 1080172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = (($l7 + $l5) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = (__s32((__s8_32(ord($__astroPHP_M[$t10])))) <= __s32(4294967231));
if ($t11) { break 3; }
} while (false);
$t12 = ($l9 === $l6);
if ($t12) { break 1; }
$t13 = (($l7 + $l9) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = (__s32((__s8_32(ord($__astroPHP_M[$t13])))) <= __s32(4294967231));
if ($t14) { break 2; }
} while (false);
$l9 = ($l9 - $l5) & 0xFFFFFFFF;
$l6 = ($l7 + $l5) & 0xFFFFFFFF;
do {
$t15 = (((int)((($l15 & 65536) === 0))) === 0);
if ($t15) { break 1; }
$l7 = $l9;
$l10 = $l6;
$l11 = 0;
$l9 = $l9;
$l6 = $l6;
break 9;
} while (false);
C472::f472(($l3 + 32) & 0xFFFFFFFF, $l1, $l10);
$t16 = $l3 + 36; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l11 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l3 + 32; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l12 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l12 === 0);
if ($t18) { break 3; }
do {
do {
$t19 = ($l9 > 7);
if ($t19) { break 1; }
$t20 = $l9;
if ($t20) { break 2; }
$l9 = 0;
break 6;
} while (false);
C1908::f1908(($l3 + 24) & 0xFFFFFFFF, 13, $l6, $l9);
$t21 = $l3 + 24; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l10 = unpack('V', $__astroPHP_M, $t21)[1];
$l7 = $l10;
$t22 = ($l10 !== 1);
if ($t22) { break 4; }
break 3;
} while (false);
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l7 = $l7;
$t23 = (($l6 + $l7) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ((ord($__astroPHP_M[$t23])) !== 13);
if ($t24) { break 1; }
$l7 = 1;
break 4;
} while (false);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l10;
$t25 = ($l9 !== $l10);
if ($t25) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1898::f1898($l7, $l6, $l5, $l9, 1080152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t26 = ($l7 !== 1);
if ($t26) { break 1; }
$t27 = $l1 + 544; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l7 = unpack('V', $__astroPHP_M, $t27)[1];
C1736::f1736(($l3 + 64) & 0xFFFFFFFF, 1079703, 2, $l6, $l9);
C135::f135(($l3 + 52) & 0xFFFFFFFF, $l6, $l9, ($l3 + 64) & 0xFFFFFFFF, 1080168, 1);
C1591::f1591(($l3 + 16) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$t28 = $l3 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l9 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l3 + 20; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l6 = unpack('V', $__astroPHP_M, $t29)[1];
C1735::f1735(($l3 + 64) & 0xFFFFFFFF, 13, $l9, $l6);
C137::f137(($l3 + 40) & 0xFFFFFFFF, $l9, $l6, ($l3 + 64) & 0xFFFFFFFF, 1080168, 1);
C1591::f1591(($l3 + 8) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
$t30 = $l3 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l13 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l3 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l9 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l7 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l10 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l10 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l14 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l9 <= $l14);
if ($t34) { break 3; }
$l6 = 0;
break 4;
} while (false);
$l9 = $l9;
} while (false);
$l6 = $l6;
break 3;
} while (false);
$l6 = 0;
$l14 = ($l14 - $l9) & 0xFFFFFFFF;
$t35 = $l10; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l14 < (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
$t37 = $l10 + 16; $t38 = $l14; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l6 = $l14;
} while (false);
$l10 = $l6;
$l6 = $l10;
do {
$t39 = $l10;
if ($t39) { break 1; }
$t40 = C1786::f1786($l7, 1, $l9);
$l6 = $t40;
} while (false);
do {
$l6 = $l6;
$t41 = ($l6 === 0);
if ($t41) { break 1; }
do {
$t42 = ($l9 === 0);
if ($t42) { break 1; }
__copy($__astroPHP_M, $l6, $l13, $l9);
} while (false);
do {
$t43 = $l3 + 40; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ((unpack('V', $__astroPHP_M, $t43)[1]) === 4294967295);
if ($t44) { break 1; }
C132::f132(($l3 + 40) & 0xFFFFFFFF);
C106::f106(($l3 + 40) & 0xFFFFFFFF);
} while (false);
do {
$t45 = $l3 + 52; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ((unpack('V', $__astroPHP_M, $t45)[1]) === 4294967295);
if ($t46) { break 1; }
C132::f132(($l3 + 52) & 0xFFFFFFFF);
C106::f106(($l3 + 52) & 0xFFFFFFFF);
} while (false);
$l9 = $l9;
$l6 = $l6;
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l11;
$l10 = $l12;
$t47 = $l1 + 299; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l11 = (ord($__astroPHP_M[$t47])) & 1;
$l9 = $l9;
$l6 = $l6;
} while (false);
$l12 = $l6;
$l14 = $l9;
$l11 = $l11;
$l9 = $l10;
$l7 = $l7;
do {
$t48 = $l1 + 296; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = (((((((unpack('P', $__astroPHP_M, $t48)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t49) { break 1; }
$t50 = $l1 + 298; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$t51 = (((ord($__astroPHP_M[$t50])) & 1) === 0);
if ($t51) { break 1; }
$t52 = $l1 + 288; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$l16 = unpack('P', $__astroPHP_M, $t52)[1];
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t53 = $l1 + 292; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 548; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C151::f151(($l3 + 64) & 0xFFFFFFFF, $l1);
$t56 = $l3 + 64; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l16 = unpack('P', $__astroPHP_M, $t56)[1];
$t57 = $l3 + 72; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 296; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l1 + 288; $t61 = $l16; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l1 + 548; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l6 = ((unpack('V', $__astroPHP_M, $t62)[1]) - $l8) & 0xFFFFFFFF;
do {
$t63 = $l2;
if ($t63) { break 1; }
$t64 = $l9;
if ($t64) { break 1; }
$t65 = C530::f530($l5, $l6);
$l2 = $t65;
do {
$t66 = $l1 + 328; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l10 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l1 + 320; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ($l10 !== (unpack('V', $__astroPHP_M, $t67)[1]));
if ($t68) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t69 = $l1 + 324; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = (((unpack('V', $__astroPHP_M, $t69)[1]) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t71 = $l2; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 328; $t73 = ($l10 + 1) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
$t74 = $l0 + 29; $t75 = $l11; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l0 + 24; $t77 = 4294967295; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0 + 20; $t79 = $l7; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0 + 16; $t81 = $l9; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0 + 12; $t83 = $l14; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0 + 8; $t85 = $l12; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 4; $t87 = $l6; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0; $t89 = $l5; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$l1 = $l4 & 255;
$t90 = $l0 + 28; $t91 = ((int)(($l1 === 162))) | ((int)(($l1 === 165))); if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255);
$__astroPHP_G0 = ($l3 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
