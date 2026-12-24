<?php
namespace AstroPHP\Internal\Generated;
final class C1011 {
public static function f1011($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l8 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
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
$t0 = ($l5 >= $l4);
if ($t0) { break 1; }
$l9 = ($l3 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1 = $l9 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l10 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
do {
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l11 = (int)(((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295));
$t3 = $l11;
if ($t3) { break 1; }
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) < 8);
if ($t5) { break 1; }
$t6 = $l8 + 32; $t7 = 4294967294; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l8 + 36; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l8 + 48; $t11 = 4294967294; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l8 + 52; $t13 = $l9; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C981::f981(($l8 + 8) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF, ($l8 + 48) & 0xFFFFFFFF);
$t14 = $l8 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l8 + 40; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l8 + 8; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l23 = unpack('P', $__astroPHP_M, $t17)[1];
$t18 = $l8 + 32; $t19 = $l23; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
do {
do {
$t20 = ((($l23 & 0xFFFFFFFF)) === 4294967295);
if ($t20) { break 1; }
$t21 = $l8 + 40; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l11 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l8 + 36; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l12 = unpack('V', $__astroPHP_M, $t22)[1];
break 2;
} while (false);
do {
$t23 = $l8 + 36; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ((unpack('V', $__astroPHP_M, $t23)[1]) === 1);
if ($t24) { break 1; }
$l11 = 0;
$l12 = 4;
break 2;
} while (false);
$l11 = 1;
$l12 = ($l8 + 40) & 0xFFFFFFFF;
} while (false);
$l10 = $l12;
$l12 = $l11;
do {
do {
$t25 = $l9; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l13 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = ($l13 === 4294967295);
if ($t26) { break 1; }
$t27 = $l9 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l11 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l9 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l14 = unpack('V', $__astroPHP_M, $t28)[1];
break 2;
} while (false);
do {
$t29 = $l9 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ((unpack('V', $__astroPHP_M, $t29)[1]) === 1);
if ($t30) { break 1; }
$l11 = 0;
$l14 = 4;
break 2;
} while (false);
$l11 = 1;
$l14 = ($l9 + 8) & 0xFFFFFFFF;
} while (false);
$l15 = $l14;
do {
do {
$l11 = $l11;
$t31 = ($l12 === $l11);
if ($t31) { break 1; }
$l11 = (((int)(($l12 > $l11))) - ((int)(($l12 < $l11)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l11 = ($l15 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = $l11;
$l11 = $l11;
$l12 = ($l10 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l16 = $l16;
do {
$l14 = $l12;
$l17 = (int)(($l10 === $l14));
$t32 = ($l17 === 0);
if ($t32) { break 1; }
$l18 = $l16;
break 3;
} while (false);
$l19 = ($l14 + 4294967292) & 0xFFFFFFFF;
$l12 = ($l11 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l18 = (int)(($l15 === $l11));
$t33 = ($l18 === 0);
if ($t33) { break 1; }
$l20 = 1;
$l21 = 0;
break 2;
} while (false);
$t34 = $l19; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l20 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l21 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = (((int)(($l20 > $l21))) - ((int)(($l20 < $l21)))) & 0xFFFFFFFF;
$l21 = (int)(($l20 === $l21));
$l20 = ($l21) ? 4294967294 : $t36;
$l21 = $l21;
} while (false);
$l22 = ($l18) ? $l16 : $l12;
$l16 = $l22;
$l11 = ($l18) ? $l11 : $l12;
$l12 = ($l17) ? $l14 : $l19;
$l18 = $l22;
$l19 = $l20;
$t37 = $l21;
if ($t37) { continue 1; }
break;
}
} while (false);
$l12 = $l18;
$l11 = $l19;
$t38 = ($l10 !== $l14);
if ($t38) { break 1; }
$l11 = (($l15 !== $l12)) ? 4294967295 : 0;
} while (false);
do {
$l11 = $l11;
$t39 = (($l11 & 255) === 254);
if ($t39) { break 1; }
$t40 = (__s32((__s8_32($l11 & 255))) < __s32(0));
if ($t40) { break 3; }
} while (false);
C1867::f1867(1106236, 37, 1106276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = $l6 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l5 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l11;
if ($t42) { break 2; }
$t43 = $l0 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l14 = (int)(((unpack('V', $__astroPHP_M, $t43)[1]) === 0));
$l11 = $l14;
$l12 = $l11;
$l11 = $l11;
$t44 = ($l14 === 0);
if ($t44) { break 3; }
break 9;
} while (false);
do {
do {
$t45 = $l8 + 20; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ((unpack('V', $__astroPHP_M, $t45)[1]) === 4294967295);
if ($t46) { break 1; }
$t47 = $l8 + 28; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l11 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l8 + 24; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l12 = unpack('V', $__astroPHP_M, $t48)[1];
break 2;
} while (false);
do {
$t49 = $l8 + 24; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ((unpack('V', $__astroPHP_M, $t49)[1]) === 1);
if ($t50) { break 1; }
$l11 = 0;
$l12 = 4;
break 2;
} while (false);
$l11 = 1;
$l12 = ($l8 + 28) & 0xFFFFFFFF;
} while (false);
$l10 = $l12;
$l12 = $l11;
do {
do {
$t51 = ($l13 === 4294967295);
if ($t51) { break 1; }
$t52 = $l9 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l11 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l9 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l14 = unpack('V', $__astroPHP_M, $t53)[1];
break 2;
} while (false);
do {
$t54 = $l9 + 4; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ((unpack('V', $__astroPHP_M, $t54)[1]) === 1);
if ($t55) { break 1; }
$l11 = 0;
$l14 = 4;
break 2;
} while (false);
$l11 = 1;
$l14 = ($l9 + 8) & 0xFFFFFFFF;
} while (false);
$l15 = $l14;
do {
do {
$l11 = $l11;
$t56 = ($l12 === $l11);
if ($t56) { break 1; }
$l11 = (((int)(($l12 > $l11))) - ((int)(($l12 < $l11)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l11 = ($l15 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = $l11;
$l11 = $l11;
$l12 = ($l10 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l16 = $l16;
do {
$l14 = $l12;
$l17 = (int)(($l10 === $l14));
$t57 = ($l17 === 0);
if ($t57) { break 1; }
$l18 = $l16;
break 3;
} while (false);
$l19 = ($l14 + 4294967292) & 0xFFFFFFFF;
$l12 = ($l11 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l18 = (int)(($l15 === $l11));
$t58 = ($l18 === 0);
if ($t58) { break 1; }
$l20 = 1;
$l21 = 0;
break 2;
} while (false);
$t59 = $l19; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l20 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l21 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = (((int)(($l20 > $l21))) - ((int)(($l20 < $l21)))) & 0xFFFFFFFF;
$l21 = (int)(($l20 === $l21));
$l20 = ($l21) ? 4294967294 : $t61;
$l21 = $l21;
} while (false);
$l22 = ($l18) ? $l16 : $l12;
$l16 = $l22;
$l11 = ($l18) ? $l11 : $l12;
$l12 = ($l17) ? $l14 : $l19;
$l18 = $l22;
$l19 = $l20;
$t62 = $l21;
if ($t62) { continue 1; }
break;
}
} while (false);
$l12 = $l18;
$l11 = $l19;
$t63 = ($l10 !== $l14);
if ($t63) { break 1; }
$l11 = (($l15 !== $l12)) ? 4294967295 : 0;
} while (false);
$l11 = $l11;
$t64 = (($l11 & 255) === 254);
if ($t64) { break 4; }
$t65 = (__s32((__s8_32($l11 & 255))) >= __s32(0));
if ($t65) { break 4; }
$l11 = ($l8 + 20) & 0xFFFFFFFF;
$t66 = $l11 + 8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l8 + 56; $t68 = unpack('V', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l11; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l8 + 48; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$l11 = ($l5 + 4294967295) & 0xFFFFFFFF;
C1011::f1011(($l8 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l11, $l6, $l7);
$t72 = $l8 + 16; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l8 + 56; $t74 = unpack('V', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l8 + 8; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l8 + 48; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
C1011::f1011(($l8 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l11, $l6, $l7);
$t78 = $l0; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l11 = unpack('V', $__astroPHP_M, $t78)[1];
$l6 = $l11;
$t79 = ((($l11 + 4294967295) & 0xFFFFFFFF) > 4294967293);
if ($t79) { break 12; }
break 11;
} while (false);
$t80 = $l0 + 4; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l14 = (unpack('V', $__astroPHP_M, $t80)[1]) ^ 1;
$l11 = $l14;
$l12 = $l11;
$l11 = $l11;
$t81 = $l14;
if ($t81) { break 7; }
} while (false);
$l15 = $l12;
$t82 = $l0 + 8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l8 + 32; $t84 = unpack('V', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0 + 4; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l11 = unpack('V', $__astroPHP_M, $t85)[1];
do {
$t86 = $l0; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l12 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = ($l12 !== 4294967295);
if ($t87) { break 1; }
$l14 = $l11;
break 5;
} while (false);
$l21 = (int)(($l2 !== 0));
$l22 = ((($l8 + 48) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = $l1;
$l20 = (int)(($l1 < 65536));
$l11 = $l11;
$l12 = $l12;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l12;
$l11 = $l11;
do {
$t88 = $l8 + 32; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ((unpack('V', $__astroPHP_M, $t88)[1]) > 1);
if ($t89) { break 1; }
$l1 = $l11;
$l12 = $l12;
$t90 = $l8 + 32; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l14 = (int)(((unpack('V', $__astroPHP_M, $t90)[1]) === 0));
$l11 = $l11;
break 7;
} while (false);
$t91 = $l8 + 52; $t92 = $l11; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l8 + 48; $t94 = $l12; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l8 + 32; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = $l8 + 56; $t97 = unpack('V', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = ($l1 === 0);
if ($t98) { break 4; }
$t99 = $l8 + 48; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l11 = unpack('V', $__astroPHP_M, $t99)[1];
do {
do {
do {
do {
do {
do {
$t100 = $l20;
if ($t100) { break 1; }
do {
$t101 = $l8 + 52; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l12 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = $l8 + 56; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l11 = (int)(($l11 === 4294967295));
$l14 = ($l11) ? $l12 : (unpack('V', $__astroPHP_M, $t102)[1]);
$t103 = $l14;
if ($t103) { break 1; }
$l14 = 0;
break 7;
} while (false);
$l11 = ($l11) ? (($l12 & 1) ? $l22 : 4) : $l12;
$l14 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
$l19 = ($l14 + 4294967292) & 0xFFFFFFFF;
$t104 = $l19;
if ($t104) { break 2; }
$l24 = 0;
$l11 = ($l11 + $l14) & 0xFFFFFFFF;
break 3;
} while (false);
$t105 = $l8 + 52; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l12 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l8 + 56; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l11 = (int)(($l11 === 4294967295));
$l14 = ($l11) ? $l12 : (unpack('V', $__astroPHP_M, $t106)[1]);
$t107 = $l14;
if ($t107) { break 4; }
$l14 = 0;
break 5;
} while (false);
$l12 = ((($l19 >> (2 & 31)) + 1) & 0xFFFFFFFF) & 2147483646;
$l11 = ((($l11 + $l14) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l24 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l14 = ($l11 + 4) & 0xFFFFFFFF;
$t108 = $l14; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l24 = ($l24 << (32 & 63)) | (unpack('V', $__astroPHP_M, $t108)[1]);
$l25 = __divu64($l24, $l23);
$t109 = $l14; $t110 = $l25; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l11; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l24 = ((__sub64($l24, (__mul64($l25, $l23)))) << (32 & 63)) | (unpack('V', $__astroPHP_M, $t111)[1]);
$l25 = __divu64($l24, $l23);
$t112 = $l11; $t113 = $l25; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$l14 = ($l12 + 4294967294) & 0xFFFFFFFF;
$l12 = $l14;
$l18 = ($l11 + 4294967288) & 0xFFFFFFFF;
$l11 = $l18;
$l25 = __sub64($l24, (__mul64($l25, $l23)));
$l24 = $l25;
$t114 = $l14;
if ($t114) { continue 1; }
break;
}
do {
$t115 = (($l19 & 4) === 0);
if ($t115) { break 1; }
$l24 = $l25;
break 3;
} while (false);
$l24 = $l25;
$l11 = ($l18 + 8) & 0xFFFFFFFF;
} while (false);
$l11 = ($l11 + 4294967292) & 0xFFFFFFFF;
$t116 = $l11; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l24 = ($l24 << (32 & 63)) | (unpack('V', $__astroPHP_M, $t116)[1]);
$l25 = __divu64($l24, $l23);
$t117 = $l11; $t118 = $l25; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$l24 = __sub64($l24, (__mul64($l25, $l23)));
} while (false);
$l14 = ($l24 & 0xFFFFFFFF);
break 2;
} while (false);
$l16 = ((($l11) ? (($l12 & 1) ? $l22 : 4) : $l12) + 4294967292) & 0xFFFFFFFF;
$l11 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
$l12 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l14 = ($l16 + $l11) & 0xFFFFFFFF;
$t119 = $l14; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$t120 = $l14;
$l14 = unpack('V', $__astroPHP_M, $t119)[1];
$l18 = $l14 >> (16 & 31);
$l12 = __divu(($l18 | (($l12 << (16 & 31)) & 0xFFFFFFFF)), $l1);
$l14 = (((($l18 - (__mul32($l12, $l1))) & 0xFFFFFFFF) << (16 & 31)) & 0xFFFFFFFF) | ($l14 & 65535);
$l18 = __divu($l14, $l1);
$t121 = $t120; $t122 = $l18 | (($l12 << (16 & 31)) & 0xFFFFFFFF); if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$l19 = ($l11 + 4294967292) & 0xFFFFFFFF;
$l11 = $l19;
$l14 = ($l14 - (__mul32($l18, $l1))) & 0xFFFFFFFF;
$l12 = $l14;
$l14 = $l14;
$t123 = $l19;
if ($t123) { continue 1; }
break;
}
} while (false);
$l11 = $l14;
C984::f984(($l8 + 48) & 0xFFFFFFFF);
$t124 = $l8 + 56; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l17 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = $l8 + 52; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l19 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = $l8 + 48; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$l16 = unpack('V', $__astroPHP_M, $t126)[1];
do {
do {
$t127 = ($l2 === 0);
if ($t127) { break 1; }
$l12 = $l21;
$l14 = $l11;
$t128 = ($l7 === 0);
if ($t128) { break 2; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l12;
$l12 = $l14;
$l14 = __divu($l12, $l7);
$l18 = ($l12 - (__mul32($l14, $l7))) & 0xFFFFFFFF;
do {
$t129 = $l6 + 8; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l12 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l6; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = ($l12 !== (unpack('V', $__astroPHP_M, $t130)[1]));
if ($t131) { break 1; }
C1856::f1856($l6);
} while (false);
$t132 = $l6 + 4; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = (((unpack('V', $__astroPHP_M, $t132)[1]) + $l12) & 0xFFFFFFFF); $t134 = $l18; if ($t133 < 0 || $t133 + 1 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255);
$t135 = $l6 + 8; $t136 = ($l12 + 1) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$l12 = ($l11 + 1) & 0xFFFFFFFF;
$l14 = $l14;
$t137 = ($l11 < $l2);
if ($t137) { continue 1; }
break;
}
} while (false);
$t138 = $l8 + 32; $t139 = $l17; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$l11 = $l19;
$l12 = $l16;
$l14 = $l19;
$t140 = ($l16 === 4294967295);
if ($t140) { break 6; }
continue 2;
} while (false);
break;
}
C1910::f1910(1106204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l5, $l4, 1106220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1106292, 37, 1106332);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1106380, 51, 1106552);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = $l14;
$t141 = ($l11 !== 1);
if ($t141) { break 3; }
$l1 = $l11;
$l12 = 4294967295;
$l14 = 0;
$l11 = ($l8 + 32) & 0xFFFFFFFF;
} while (false);
$l11 = $l11;
$l18 = $l12;
$l2 = $l1;
$t142 = $l14;
if ($t142) { break 2; }
do {
$t143 = $l11; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l11 = unpack('V', $__astroPHP_M, $t143)[1];
$t144 = ($l11 === 0);
if ($t144) { break 1; }
$t145 = ($l7 === 0);
if ($t145) { break 4; }
$l12 = $l11;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l12;
$l1 = __divu($l11, $l7);
$l14 = ($l11 - (__mul32($l1, $l7))) & 0xFFFFFFFF;
do {
$t146 = $l6 + 8; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l12 = unpack('V', $__astroPHP_M, $t146)[1];
$t147 = $l6; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$t148 = ($l12 !== (unpack('V', $__astroPHP_M, $t147)[1]));
if ($t148) { break 1; }
C1856::f1856($l6);
} while (false);
$t149 = $l6 + 4; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$t150 = (((unpack('V', $__astroPHP_M, $t149)[1]) + $l12) & 0xFFFFFFFF); $t151 = $l14; if ($t150 < 0 || $t150 + 1 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255);
$t152 = $l6 + 8; $t153 = ($l12 + 1) & 0xFFFFFFFF; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$l12 = $l1;
$t154 = ($l7 <= $l11);
if ($t154) { continue 1; }
break;
}
} while (false);
do {
$t155 = ((($l18 + 4294967295) & 0xFFFFFFFF) > 4294967293);
if ($t155) { break 1; }
C84::f84($l2, ($l18 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$l11 = $l15;
} while (false);
$l1 = $l11;
do {
$t156 = $l6 + 8; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l11 = unpack('V', $__astroPHP_M, $t156)[1];
$l7 = ($l5 + (($l10 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t157 = ($l11 >= $l7);
if ($t157) { break 1; }
$l12 = $l11;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l11 = $l12;
$t158 = $l6; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = ($l11 !== (unpack('V', $__astroPHP_M, $t158)[1]));
if ($t159) { break 1; }
C1856::f1856($l6);
} while (false);
$t160 = $l6 + 4; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$t161 = (((unpack('V', $__astroPHP_M, $t160)[1]) + $l11) & 0xFFFFFFFF); $t162 = 0; if ($t161 < 0 || $t161 + 1 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t163 = $l6 + 8; $t164 = $l11; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$l12 = $l11;
$t165 = ($l7 !== $l11);
if ($t165) { continue 1; }
break;
}
} while (false);
$t166 = ($l1 === 0);
if ($t166) { break 4; }
$t167 = $l0; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l11 = unpack('V', $__astroPHP_M, $t167)[1];
$l6 = $l11;
$t168 = ((($l11 + 4294967295) & 0xFFFFFFFF) < 4294967294);
if ($t168) { break 3; }
break 4;
} while (false);
C1881::f1881(0, 0, 1106172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1910::f1910(1106188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t169 = $l0 + 4; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
C84::f84(unpack('V', $__astroPHP_M, $t169)[1], ($l6 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l8 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
