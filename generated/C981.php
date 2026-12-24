<?php
namespace AstroPHP\Internal\Generated;
final class C981 {
public static function f981($l0, $l1, $l2) {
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$l6 = (($l5 === 4294967294)) ? $l4 : $l2;
$t2 = $l6; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l7 === 4294967295);
if ($t3) { break 1; }
$t4 = $l6 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l8 = (int)(((unpack('V', $__astroPHP_M, $t4)[1]) === 0));
break 2;
} while (false);
$t5 = $l6 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = (unpack('V', $__astroPHP_M, $t5)[1]) ^ 1;
} while (false);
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
$t6 = $l8;
if ($t6) { break 1; }
do {
do {
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l10 = unpack('V', $__astroPHP_M, $t8)[1];
$l8 = (($l10 === 4294967294)) ? $l9 : $l1;
$t9 = $l8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l11 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l11 === 4294967295);
if ($t10) { break 1; }
$t11 = $l8 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) === 0);
if ($t12) { break 2; }
break 4;
} while (false);
$t13 = $l8 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = (((unpack('V', $__astroPHP_M, $t13)[1]) ^ 1) === 0);
if ($t14) { break 3; }
} while (false);
$t15 = 0 + 1105360; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = 0 + 1105352; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
break 3;
} while (false);
C1871::f1871(1106380, 51, 1106408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t21 = ($l7 === 4294967295);
if ($t21) { break 1; }
$t22 = $l6 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ((unpack('V', $__astroPHP_M, $t22)[1]) !== 1);
if ($t23) { break 2; }
$t24 = $l6 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l8 = unpack('V', $__astroPHP_M, $t24)[1];
break 15;
} while (false);
$t25 = $l6 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ((unpack('V', $__astroPHP_M, $t25)[1]) !== 1);
if ($t26) { break 1; }
$t27 = (1 === 0);
if ($t27) { break 1; }
$l8 = ($l6 + 8) & 0xFFFFFFFF;
break 14;
} while (false);
do {
do {
$t28 = ($l11 === 4294967295);
if ($t28) { break 1; }
$t29 = $l8 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l11 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l8 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l8 = unpack('V', $__astroPHP_M, $t30)[1];
break 2;
} while (false);
do {
$t31 = $l8 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ((unpack('V', $__astroPHP_M, $t31)[1]) === 1);
if ($t32) { break 1; }
$l11 = 0;
$l8 = 4;
break 2;
} while (false);
$l11 = 1;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
} while (false);
$l12 = $l8;
$l11 = $l11;
do {
do {
$t33 = ($l7 === 4294967295);
if ($t33) { break 1; }
$t34 = $l6 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l8 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l6 + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l13 = unpack('V', $__astroPHP_M, $t35)[1];
break 2;
} while (false);
do {
$t36 = $l6 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ((unpack('V', $__astroPHP_M, $t36)[1]) === 1);
if ($t37) { break 1; }
$l8 = 0;
$l13 = 4;
break 2;
} while (false);
$l8 = 1;
$l13 = ($l6 + 8) & 0xFFFFFFFF;
} while (false);
$l14 = $l13;
do {
do {
$l8 = $l8;
$t38 = ($l11 === $l8);
if ($t38) { break 1; }
$l8 = (((int)(($l11 > $l8))) - ((int)(($l11 < $l8)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = ($l14 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = $l8;
$l8 = $l8;
$l11 = ($l12 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l15 = $l15;
do {
$l13 = $l11;
$l16 = (int)(($l12 === $l13));
$t39 = ($l16 === 0);
if ($t39) { break 1; }
$l17 = $l15;
break 3;
} while (false);
$l18 = ($l13 + 4294967292) & 0xFFFFFFFF;
$l11 = ($l8 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l17 = (int)(($l14 === $l8));
$t40 = ($l17 === 0);
if ($t40) { break 1; }
$l19 = 1;
$l20 = 0;
break 2;
} while (false);
$t41 = $l18; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l19 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l11; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l20 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = (((int)(($l19 > $l20))) - ((int)(($l19 < $l20)))) & 0xFFFFFFFF;
$l20 = (int)(($l19 === $l20));
$l19 = ($l20) ? 4294967294 : $t43;
$l20 = $l20;
} while (false);
$l21 = ($l17) ? $l15 : $l11;
$l15 = $l21;
$l8 = ($l17) ? $l8 : $l11;
$l11 = ($l16) ? $l13 : $l18;
$l17 = $l21;
$l18 = $l19;
$t44 = $l20;
if ($t44) { continue 1; }
break;
}
} while (false);
$l11 = $l17;
$l8 = $l18;
$t45 = ($l12 !== $l13);
if ($t45) { break 1; }
$l8 = (($l14 !== $l11)) ? 4294967295 : 0;
} while (false);
do {
do {
do {
$t46 = $l8 & 255;
if ($t46 === 0) { break 3; } elseif ($t46 === 1) { break 2; } else { break 1; }
} while (false);
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l8 = unpack('V', $__astroPHP_M, $t47)[1];
do {
$t48 = ($l10 === 4294967294);
if ($t48) { break 1; }
$l11 = $l10;
$l8 = $l8;
$t49 = $l1 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l13 = unpack('V', $__astroPHP_M, $t49)[1];
break 15;
} while (false);
$t50 = $l8 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l17 = unpack('V', $__astroPHP_M, $t50)[1];
do {
$t51 = $l8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ((unpack('V', $__astroPHP_M, $t51)[1]) === 4294967295);
if ($t52) { break 1; }
$t53 = $l8 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l18 = unpack('V', $__astroPHP_M, $t53)[1];
$l11 = 4294967295;
$l8 = $l17;
do {
do {
$t54 = $l17;
if ($t54 === 0) { break 17; } elseif ($t54 === 1) { break 1; } else { break 2; }
} while (false);
$l11 = 4294967295;
$l8 = 1;
$t55 = $l18; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l13 = unpack('V', $__astroPHP_M, $t55)[1];
break 16;
} while (false);
do {
do {
do {
$t56 = $l17;
if ($t56) { break 1; }
$l8 = 4;
$l13 = 0;
break 2;
} while (false);
C87::f87();
do {
$l11 = ($l17 << (2 & 31)) & 0xFFFFFFFF;
$t57 = C83::f83($l11, 4);
$l8 = $t57;
$t58 = $l8;
if ($t58) { break 1; }
$l8 = $l11;
$l13 = 4;
$l11 = 1;
break 3;
} while (false);
$l8 = $l8;
$l13 = $l17;
} while (false);
$l11 = 0;
} while (false);
$l13 = $l13;
$l8 = $l8;
$t59 = $l11;
if ($t59) { break 6; }
do {
$t60 = $l17;
if ($t60) { break 1; }
$l11 = $l13;
$l8 = $l8;
$l13 = 0;
break 16;
} while (false);
$l11 = ($l17 << (2 & 31)) & 0xFFFFFFFF;
$t61 = ($l11 === 0);
if ($t61) { break 13; }
__copy($__astroPHP_M, $l8, $l18, $l11);
break 13;
} while (false);
$l11 = 4294967295;
$t62 = $l8 + 4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l8 = unpack('V', $__astroPHP_M, $t62)[1];
break 13;
} while (false);
do {
do {
$t63 = ($l7 === 4294967295);
if ($t63) { break 1; }
$t64 = $l6 + 4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l6 + 8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l8 = unpack('V', $__astroPHP_M, $t65)[1];
$l8 = ($l8) ? (((((unpack('V', $__astroPHP_M, $t64)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF) : 0;
break 2;
} while (false);
$t66 = $l6 + 4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l8 = (unpack('V', $__astroPHP_M, $t66)[1]) ? (($l6 + 8) & 0xFFFFFFFF) : 0;
} while (false);
$l8 = $l8;
$t67 = ($l8 === 0);
if ($t67) { break 5; }
$t68 = $l8; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l8 = unpack('V', $__astroPHP_M, $t68)[1];
$l11 = __clz32($l8);
$t69 = $l11;
if ($t69) { break 3; }
C1013::f1013($l0, $l1, $l6);
$t70 = $l2; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l8 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = ($l8 === 4294967294);
if ($t71) { break 16; }
$t72 = ($l8 === 4294967295);
if ($t72) { break 16; }
$t73 = ($l8 === 0);
if ($t73) { break 16; }
$t74 = $l2 + 4; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
C84::f84(unpack('V', $__astroPHP_M, $t74)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
break 16;
} while (false);
$t75 = 0 + 1105272; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = $l0 + 8; $t77 = unpack('V', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = 0 + 1105264; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l0; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
} while (false);
$t81 = 0 + 1105360; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l0 + 20; $t83 = unpack('V', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = 0 + 1105352; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l0 + 12; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
do {
$t87 = (__s32($l5) < __s32(1));
if ($t87) { break 1; }
C84::f84($l4, ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t88 = (__s32($l10) < __s32(1));
if ($t88) { break 14; }
C84::f84($l9, ($l10 << (2 & 31)) & 0xFFFFFFFF, 4);
break 14;
} while (false);
do {
do {
$t89 = $l1 + 4; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l13 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l18 = unpack('V', $__astroPHP_M, $t90)[1];
$l15 = (int)(($l18 === 4294967294));
$l17 = ($l15) ? $l13 : $l1;
$t91 = $l17; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = ((unpack('V', $__astroPHP_M, $t91)[1]) === 4294967295);
if ($t92) { break 1; }
$t93 = $l17 + 8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l17 = (int)(((unpack('V', $__astroPHP_M, $t93)[1]) === 0));
break 2;
} while (false);
$t94 = (($l15) ? (($l13 + 4) & 0xFFFFFFFF) : (($l1 + 4) & 0xFFFFFFFF)); if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l17 = (unpack('V', $__astroPHP_M, $t94)[1]) ^ 1;
} while (false);
do {
$t95 = $l17;
if ($t95) { break 1; }
C982::f982(($l3 + 48) & 0xFFFFFFFF, $l1, (int)(($l8 === 0)), $l11 & 31);
break 8;
} while (false);
do {
$t96 = ($l18 === 4294967294);
if ($t96) { break 1; }
$t97 = $l1 + 8; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = $l3 + 56; $t99 = unpack('V', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l1; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$t101 = $l3 + 48; $t102 = unpack('P', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
break 8;
} while (false);
$t103 = $l13 + 8; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l17 = unpack('V', $__astroPHP_M, $t103)[1];
do {
do {
$t104 = $l13; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = ((unpack('V', $__astroPHP_M, $t104)[1]) === 4294967295);
if ($t105) { break 1; }
$t106 = $l13 + 4; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l16 = unpack('V', $__astroPHP_M, $t106)[1];
$l13 = $l17;
$l15 = 4294967295;
do {
do {
$t107 = $l17;
if ($t107 === 0) { break 10; } elseif ($t107 === 1) { break 1; } else { break 2; }
} while (false);
$t108 = $l16; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l18 = unpack('V', $__astroPHP_M, $t108)[1];
$l13 = 1;
break 3;
} while (false);
do {
do {
do {
$t109 = $l17;
if ($t109) { break 1; }
$l13 = 4;
$l18 = 0;
break 2;
} while (false);
C87::f87();
do {
$l18 = ($l17 << (2 & 31)) & 0xFFFFFFFF;
$t110 = C83::f83($l18, 4);
$l13 = $t110;
$t111 = $l13;
if ($t111) { break 1; }
$l13 = $l18;
$l18 = 4;
$l15 = 1;
break 3;
} while (false);
$l13 = $l13;
$l18 = $l17;
} while (false);
$l15 = 0;
} while (false);
$l19 = $l18;
$l13 = $l13;
$t112 = $l15;
if ($t112) { break 5; }
do {
$t113 = $l17;
if ($t113) { break 1; }
$l18 = 0;
break 8;
} while (false);
$l18 = ($l17 << (2 & 31)) & 0xFFFFFFFF;
$t114 = ($l18 === 0);
if ($t114) { break 6; }
__copy($__astroPHP_M, $l13, $l16, $l18);
break 6;
} while (false);
$l18 = $l17;
$t115 = $l13 + 4; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l13 = unpack('V', $__astroPHP_M, $t115)[1];
} while (false);
$l15 = 4294967295;
break 6;
} while (false);
C1851::f1851($l13, $l8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1106364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l19, $l13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = $l17;
} while (false);
$l13 = $l13;
$l15 = $l19;
} while (false);
$t116 = $l3 + 56; $t117 = $l18; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l3 + 52; $t119 = $l13; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l3 + 48; $t121 = $l15; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
} while (false);
do {
do {
$t122 = $l2 + 4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l13 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = $l2; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l18 = unpack('V', $__astroPHP_M, $t123)[1];
$l15 = (int)(($l18 === 4294967294));
$l17 = ($l15) ? $l13 : $l2;
$t124 = $l17; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = ((unpack('V', $__astroPHP_M, $t124)[1]) === 4294967295);
if ($t125) { break 1; }
$t126 = $l17 + 8; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$l17 = (int)(((unpack('V', $__astroPHP_M, $t126)[1]) === 0));
break 2;
} while (false);
$t127 = (($l15) ? (($l13 + 4) & 0xFFFFFFFF) : (($l2 + 4) & 0xFFFFFFFF)); if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l17 = (unpack('V', $__astroPHP_M, $t127)[1]) ^ 1;
} while (false);
do {
do {
$t128 = $l17;
if ($t128) { break 1; }
C982::f982(($l3 + 8) & 0xFFFFFFFF, $l2, (int)(($l8 === 0)), $l11 & 31);
break 2;
} while (false);
do {
$t129 = ($l18 === 4294967294);
if ($t129) { break 1; }
$t130 = $l2 + 8; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = $l3 + 16; $t132 = unpack('V', $__astroPHP_M, $t130)[1]; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l2; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
$t134 = $l3 + 8; $t135 = unpack('P', $__astroPHP_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
__st64($__astroPHP_M, $t134, $t135);
break 2;
} while (false);
$t136 = $l13 + 8; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l17 = unpack('V', $__astroPHP_M, $t136)[1];
do {
do {
do {
do {
do {
do {
$t137 = $l13; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$t138 = ((unpack('V', $__astroPHP_M, $t137)[1]) === 4294967295);
if ($t138) { break 1; }
$t139 = $l13 + 4; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l16 = unpack('V', $__astroPHP_M, $t139)[1];
$l15 = $l17;
$l13 = 4294967295;
do {
do {
$t140 = $l17;
if ($t140 === 0) { break 8; } elseif ($t140 === 1) { break 1; } else { break 2; }
} while (false);
$t141 = $l16; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l18 = unpack('V', $__astroPHP_M, $t141)[1];
$l15 = 1;
break 3;
} while (false);
do {
do {
do {
$t142 = $l17;
if ($t142) { break 1; }
$l13 = 4;
$l18 = 0;
break 2;
} while (false);
C87::f87();
do {
$l18 = ($l17 << (2 & 31)) & 0xFFFFFFFF;
$t143 = C83::f83($l18, 4);
$l13 = $t143;
$t144 = $l13;
if ($t144) { break 1; }
$l13 = $l18;
$l18 = 4;
$l15 = 1;
break 3;
} while (false);
$l13 = $l13;
$l18 = $l17;
} while (false);
$l15 = 0;
} while (false);
$l2 = $l18;
$l13 = $l13;
$t145 = $l15;
if ($t145) { break 3; }
do {
$t146 = $l17;
if ($t146) { break 1; }
$l18 = 0;
break 6;
} while (false);
$l18 = ($l17 << (2 & 31)) & 0xFFFFFFFF;
$t147 = ($l18 === 0);
if ($t147) { break 4; }
__copy($__astroPHP_M, $l13, $l16, $l18);
break 4;
} while (false);
$l18 = $l17;
$t148 = $l13 + 4; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$l15 = unpack('V', $__astroPHP_M, $t148)[1];
} while (false);
$l13 = 4294967295;
break 4;
} while (false);
C1851::f1851($l2, $l13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = $l17;
} while (false);
$l15 = $l13;
$l13 = $l2;
} while (false);
$t149 = $l3 + 16; $t150 = $l18; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l3 + 12; $t152 = $l15; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l3 + 8; $t154 = $l13; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
} while (false);
C1013::f1013(($l3 + 24) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
do {
$t155 = $l3 + 40; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l13 = unpack('V', $__astroPHP_M, $t155)[1];
$l17 = ($l3 + 36) & 0xFFFFFFFF;
$t156 = $l3 + 36; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l15 = unpack('V', $__astroPHP_M, $t156)[1];
$l18 = (int)(($l15 === 4294967294));
$t157 = (($l18) ? $l13 : $l17); if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$t158 = ((unpack('V', $__astroPHP_M, $t157)[1]) === 4294967295);
if ($t158) { break 1; }
$t159 = (($l18) ? (($l13 + 8) & 0xFFFFFFFF) : (($l3 + 44) & 0xFFFFFFFF)); if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l18 = (int)(((unpack('V', $__astroPHP_M, $t159)[1]) === 0));
break 2;
} while (false);
$t160 = (($l18) ? (($l13 + 4) & 0xFFFFFFFF) : (($l3 + 40) & 0xFFFFFFFF)); if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$l18 = (unpack('V', $__astroPHP_M, $t160)[1]) ^ 1;
} while (false);
do {
do {
$t161 = $l18;
if ($t161) { break 1; }
C1008::f1008(($l3 + 64) & 0xFFFFFFFF, $l17, (int)(($l8 === 0)), $l11 & 31);
break 2;
} while (false);
do {
$t162 = ($l15 === 4294967294);
if ($t162) { break 1; }
$t163 = $l17 + 8; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$t164 = $l3 + 72; $t165 = unpack('V', $__astroPHP_M, $t163)[1]; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l17; if ($t166 < 0 || $t166 + 8 > $__astroPHP_N) __oob($t166);
$t167 = $l3 + 64; $t168 = unpack('P', $__astroPHP_M, $t166)[1]; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
__st64($__astroPHP_M, $t167, $t168);
break 2;
} while (false);
$t169 = $l13 + 8; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l8 = unpack('V', $__astroPHP_M, $t169)[1];
do {
do {
do {
do {
do {
do {
$t170 = $l13; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$t171 = ((unpack('V', $__astroPHP_M, $t170)[1]) === 4294967295);
if ($t171) { break 1; }
$t172 = $l13 + 4; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l18 = unpack('V', $__astroPHP_M, $t172)[1];
$l13 = $l8;
$l17 = 4294967295;
do {
do {
$t173 = $l8;
if ($t173 === 0) { break 8; } elseif ($t173 === 1) { break 1; } else { break 2; }
} while (false);
$t174 = $l18; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l11 = unpack('V', $__astroPHP_M, $t174)[1];
$l13 = 1;
break 3;
} while (false);
do {
do {
do {
$t175 = $l8;
if ($t175) { break 1; }
$l11 = 4;
$l13 = 0;
break 2;
} while (false);
C87::f87();
do {
$l13 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t176 = C83::f83($l13, 4);
$l11 = $t176;
$t177 = $l11;
if ($t177) { break 1; }
$l11 = $l13;
$l13 = 4;
$l17 = 1;
break 3;
} while (false);
$l11 = $l11;
$l13 = $l8;
} while (false);
$l17 = 0;
} while (false);
$l15 = $l13;
$l13 = $l11;
$t178 = $l17;
if ($t178) { break 3; }
do {
$t179 = $l8;
if ($t179) { break 1; }
$l11 = 0;
break 6;
} while (false);
$l11 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t180 = ($l11 === 0);
if ($t180) { break 4; }
__copy($__astroPHP_M, $l13, $l18, $l11);
break 4;
} while (false);
$l11 = $l8;
$t181 = $l13 + 4; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l13 = unpack('V', $__astroPHP_M, $t181)[1];
} while (false);
$l17 = 4294967295;
break 4;
} while (false);
C1851::f1851($l15, $l13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = $l8;
} while (false);
$l13 = $l13;
$l17 = $l15;
} while (false);
$t182 = $l3 + 72; $t183 = $l11; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l3 + 68; $t185 = $l13; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l3 + 64; $t187 = $l17; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
} while (false);
$t188 = $l3 + 32; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$t189 = $l0 + 8; $t190 = unpack('V', $__astroPHP_M, $t188)[1]; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255); $__astroPHP_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroPHP_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroPHP_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$t191 = $l3 + 24; if ($t191 < 0 || $t191 + 8 > $__astroPHP_N) __oob($t191);
$t192 = $l0; $t193 = unpack('P', $__astroPHP_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroPHP_N) __oob($t192);
__st64($__astroPHP_M, $t192, $t193);
$t194 = $l3 + 64; if ($t194 < 0 || $t194 + 8 > $__astroPHP_N) __oob($t194);
$t195 = $l0 + 12; $t196 = unpack('P', $__astroPHP_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroPHP_N) __oob($t195);
__st64($__astroPHP_M, $t195, $t196);
$t197 = $l3 + 72; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$t198 = $l0 + 20; $t199 = unpack('V', $__astroPHP_M, $t197)[1]; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l3 + 8; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$l8 = unpack('V', $__astroPHP_M, $t200)[1];
$t201 = ($l8 === 4294967295);
if ($t201) { break 6; }
$t202 = ($l8 === 0);
if ($t202) { break 6; }
$t203 = $l3 + 12; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
C84::f84(unpack('V', $__astroPHP_M, $t203)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
break 6;
} while (false);
$l11 = $l13;
$l8 = $l8;
} while (false);
$l13 = $l17;
} while (false);
$t204 = $l0 + 20; $t205 = $l13; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$__astroPHP_M[$t204] = chr($t205 & 255); $__astroPHP_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroPHP_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroPHP_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l0 + 16; $t207 = $l8; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l0 + 12; $t209 = $l11; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255); $__astroPHP_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroPHP_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroPHP_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = 0 + 1105360; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$t211 = $l0 + 8; $t212 = unpack('V', $__astroPHP_M, $t210)[1]; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$__astroPHP_M[$t211] = chr($t212 & 255); $__astroPHP_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroPHP_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroPHP_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = 0 + 1105352; if ($t213 < 0 || $t213 + 8 > $__astroPHP_N) __oob($t213);
$t214 = $l0; $t215 = unpack('P', $__astroPHP_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroPHP_N) __oob($t214);
__st64($__astroPHP_M, $t214, $t215);
break 2;
} while (false);
$t216 = $l8; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$l8 = unpack('V', $__astroPHP_M, $t216)[1];
do {
do {
$t217 = ($l10 === 4294967294);
if ($t217) { break 1; }
$t218 = $l1 + 8; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$l11 = unpack('V', $__astroPHP_M, $t218)[1];
$t219 = $l3 + 68; $t220 = $l9; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l3 + 64; $t222 = $l10; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$__astroPHP_M[$t221] = chr($t222 & 255); $__astroPHP_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroPHP_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroPHP_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$l11 = $l11;
break 2;
} while (false);
$t223 = $l9 + 8; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$l11 = unpack('V', $__astroPHP_M, $t223)[1];
do {
do {
do {
do {
do {
do {
$t224 = $l9; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$t225 = ((unpack('V', $__astroPHP_M, $t224)[1]) === 4294967295);
if ($t225) { break 1; }
$t226 = $l9 + 4; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$l15 = unpack('V', $__astroPHP_M, $t226)[1];
$l17 = $l11;
$l18 = 4294967295;
do {
do {
$t227 = $l11;
if ($t227 === 0) { break 8; } elseif ($t227 === 1) { break 1; } else { break 2; }
} while (false);
$t228 = $l15; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$l13 = unpack('V', $__astroPHP_M, $t228)[1];
$l17 = 1;
break 3;
} while (false);
do {
do {
do {
$t229 = $l11;
if ($t229) { break 1; }
$l13 = 4;
$l17 = 0;
break 2;
} while (false);
C87::f87();
do {
$l17 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$t230 = C83::f83($l17, 4);
$l13 = $t230;
$t231 = $l13;
if ($t231) { break 1; }
$l13 = $l17;
$l17 = 4;
$l18 = 1;
break 3;
} while (false);
$l13 = $l13;
$l17 = $l11;
} while (false);
$l18 = 0;
} while (false);
$l16 = $l17;
$l17 = $l13;
$t232 = $l18;
if ($t232) { break 3; }
do {
$t233 = $l11;
if ($t233) { break 1; }
$l13 = 0;
break 6;
} while (false);
$l13 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$t234 = ($l13 === 0);
if ($t234) { break 4; }
__copy($__astroPHP_M, $l17, $l15, $l13);
break 4;
} while (false);
$l13 = $l11;
$t235 = $l9 + 4; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$l17 = unpack('V', $__astroPHP_M, $t235)[1];
} while (false);
$l18 = 4294967295;
break 4;
} while (false);
C1851::f1851($l16, $l17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l11;
} while (false);
$l17 = $l17;
$l18 = $l16;
} while (false);
$t236 = $l3 + 68; $t237 = $l17; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255); $__astroPHP_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroPHP_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroPHP_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l3 + 64; $t239 = $l18; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$l11 = $l13;
} while (false);
$t240 = $l3 + 72; $t241 = $l11; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$__astroPHP_M[$t240] = chr($t241 & 255); $__astroPHP_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroPHP_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroPHP_M[$t240 + 3] = chr(($t241 >> 24) & 255);
do {
$t242 = ($l8 !== 1);
if ($t242) { break 1; }
$t243 = $l3 + 72; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$t244 = $l0 + 8; $t245 = unpack('V', $__astroPHP_M, $t243)[1]; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$__astroPHP_M[$t244] = chr($t245 & 255); $__astroPHP_M[$t244 + 1] = chr(($t245 >> 8) & 255); $__astroPHP_M[$t244 + 2] = chr(($t245 >> 16) & 255); $__astroPHP_M[$t244 + 3] = chr(($t245 >> 24) & 255);
$t246 = $l3 + 64; if ($t246 < 0 || $t246 + 8 > $__astroPHP_N) __oob($t246);
$t247 = $l0; $t248 = unpack('P', $__astroPHP_M, $t246)[1]; if ($t247 < 0 || $t247 + 8 > $__astroPHP_N) __oob($t247);
__st64($__astroPHP_M, $t247, $t248);
$t249 = 0 + 1105352; if ($t249 < 0 || $t249 + 8 > $__astroPHP_N) __oob($t249);
$t250 = $l0 + 12; $t251 = unpack('P', $__astroPHP_M, $t249)[1]; if ($t250 < 0 || $t250 + 8 > $__astroPHP_N) __oob($t250);
__st64($__astroPHP_M, $t250, $t251);
$t252 = 0 + 1105360; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$t253 = $l0 + 20; $t254 = unpack('V', $__astroPHP_M, $t252)[1]; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
$__astroPHP_M[$t253] = chr($t254 & 255); $__astroPHP_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroPHP_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroPHP_M[$t253 + 3] = chr(($t254 >> 24) & 255);
break 2;
} while (false);
$t255 = ($l8 === 0);
if ($t255) { break 3; }
$t256 = $l3 + 64; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$l11 = unpack('V', $__astroPHP_M, $t256)[1];
do {
do {
do {
do {
do {
do {
$t257 = ($l8 < 65536);
if ($t257) { break 1; }
do {
do {
$t258 = ($l11 === 4294967295);
if ($t258) { break 1; }
$t259 = $l3 + 72; if ($t259 < 0 || $t259 + 4 > $__astroPHP_N) __oob($t259);
$l11 = ((unpack('V', $__astroPHP_M, $t259)[1]) << (2 & 31)) & 0xFFFFFFFF;
$t260 = $l3 + 68; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$l13 = unpack('V', $__astroPHP_M, $t260)[1];
break 2;
} while (false);
do {
$t261 = $l3 + 68; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$t262 = ((unpack('V', $__astroPHP_M, $t261)[1]) === 1);
if ($t262) { break 1; }
$l11 = 0;
$l13 = 4;
break 2;
} while (false);
$l11 = 4;
$l13 = ($l3 + 72) & 0xFFFFFFFF;
} while (false);
$l17 = $l13;
do {
$l13 = $l11;
$t263 = $l13;
if ($t263) { break 1; }
$l17 = 0;
break 7;
} while (false);
$l22 = $l8;
$l18 = ($l13 + 4294967292) & 0xFFFFFFFF;
$t264 = $l18;
if ($t264) { break 2; }
$l23 = 0;
$l8 = ($l17 + $l13) & 0xFFFFFFFF;
break 3;
} while (false);
do {
do {
$t265 = ($l11 === 4294967295);
if ($t265) { break 1; }
$t266 = $l3 + 72; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$l11 = ((unpack('V', $__astroPHP_M, $t266)[1]) << (2 & 31)) & 0xFFFFFFFF;
$t267 = $l3 + 68; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$l13 = unpack('V', $__astroPHP_M, $t267)[1];
break 2;
} while (false);
do {
$t268 = $l3 + 68; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$t269 = ((unpack('V', $__astroPHP_M, $t268)[1]) === 1);
if ($t269) { break 1; }
$l11 = 0;
$l13 = 4;
break 2;
} while (false);
$l11 = 4;
$l13 = ($l3 + 72) & 0xFFFFFFFF;
} while (false);
$l13 = $l13;
$l11 = $l11;
$t270 = $l11;
if ($t270) { break 4; }
$l17 = 0;
break 5;
} while (false);
$l11 = ((($l18 >> (2 & 31)) + 1) & 0xFFFFFFFF) & 2147483646;
$l8 = ((($l17 + $l13) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l23 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l13 = ($l8 + 4) & 0xFFFFFFFF;
$t271 = $l13; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$l23 = ($l23 << (32 & 63)) | (unpack('V', $__astroPHP_M, $t271)[1]);
$l24 = __divu64($l23, $l22);
$t272 = $l13; $t273 = $l24; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$__astroPHP_M[$t272] = chr($t273 & 255); $__astroPHP_M[$t272 + 1] = chr(($t273 >> 8) & 255); $__astroPHP_M[$t272 + 2] = chr(($t273 >> 16) & 255); $__astroPHP_M[$t272 + 3] = chr(($t273 >> 24) & 255);
$t274 = $l8; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$l23 = ((__sub64($l23, (__mul64($l24, $l22)))) << (32 & 63)) | (unpack('V', $__astroPHP_M, $t274)[1]);
$l24 = __divu64($l23, $l22);
$t275 = $l8; $t276 = $l24; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$__astroPHP_M[$t275] = chr($t276 & 255); $__astroPHP_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroPHP_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroPHP_M[$t275 + 3] = chr(($t276 >> 24) & 255);
$l13 = ($l11 + 4294967294) & 0xFFFFFFFF;
$l11 = $l13;
$l17 = ($l8 + 4294967288) & 0xFFFFFFFF;
$l8 = $l17;
$l24 = __sub64($l23, (__mul64($l24, $l22)));
$l23 = $l24;
$t277 = $l13;
if ($t277) { continue 1; }
break;
}
do {
$t278 = (($l18 & 4) === 0);
if ($t278) { break 1; }
$l22 = $l24;
break 3;
} while (false);
$l23 = $l24;
$l8 = ($l17 + 8) & 0xFFFFFFFF;
} while (false);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$t279 = $l8; if ($t279 < 0 || $t279 + 4 > $__astroPHP_N) __oob($t279);
$l23 = ($l23 << (32 & 63)) | (unpack('V', $__astroPHP_M, $t279)[1]);
$l24 = __divu64($l23, $l22);
$t280 = $l8; $t281 = $l24; if ($t280 < 0 || $t280 + 4 > $__astroPHP_N) __oob($t280);
$__astroPHP_M[$t280] = chr($t281 & 255); $__astroPHP_M[$t280 + 1] = chr(($t281 >> 8) & 255); $__astroPHP_M[$t280 + 2] = chr(($t281 >> 16) & 255); $__astroPHP_M[$t280 + 3] = chr(($t281 >> 24) & 255);
$l22 = __sub64($l23, (__mul64($l24, $l22)));
} while (false);
$l17 = ($l22 & 0xFFFFFFFF);
break 2;
} while (false);
$l16 = ($l13 + 4294967292) & 0xFFFFFFFF;
$l11 = $l11;
$l13 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l17 = ($l16 + $l11) & 0xFFFFFFFF;
$t282 = $l17; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$t283 = $l17;
$l17 = unpack('V', $__astroPHP_M, $t282)[1];
$l18 = $l17 >> (16 & 31);
$l13 = __divu(($l18 | (($l13 << (16 & 31)) & 0xFFFFFFFF)), $l8);
$l17 = (((($l18 - (__mul32($l13, $l8))) & 0xFFFFFFFF) << (16 & 31)) & 0xFFFFFFFF) | ($l17 & 65535);
$l18 = __divu($l17, $l8);
$t284 = $t283; $t285 = $l18 | (($l13 << (16 & 31)) & 0xFFFFFFFF); if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$__astroPHP_M[$t284] = chr($t285 & 255); $__astroPHP_M[$t284 + 1] = chr(($t285 >> 8) & 255); $__astroPHP_M[$t284 + 2] = chr(($t285 >> 16) & 255); $__astroPHP_M[$t284 + 3] = chr(($t285 >> 24) & 255);
$l15 = ($l11 + 4294967292) & 0xFFFFFFFF;
$l11 = $l15;
$l17 = ($l17 - (__mul32($l18, $l8))) & 0xFFFFFFFF;
$l13 = $l17;
$l17 = $l17;
$t286 = $l15;
if ($t286) { continue 1; }
break;
}
} while (false);
C984::f984(($l3 + 64) & 0xFFFFFFFF);
$l8 = $l17;
$t287 = $l0 + 20; $t288 = $l8; if ($t287 < 0 || $t287 + 4 > $__astroPHP_N) __oob($t287);
$__astroPHP_M[$t287] = chr($t288 & 255); $__astroPHP_M[$t287 + 1] = chr(($t288 >> 8) & 255); $__astroPHP_M[$t287 + 2] = chr(($t288 >> 16) & 255); $__astroPHP_M[$t287 + 3] = chr(($t288 >> 24) & 255);
$t289 = $l0 + 12; $t290 = 4294967295; if ($t289 < 0 || $t289 + 4 > $__astroPHP_N) __oob($t289);
$__astroPHP_M[$t289] = chr($t290 & 255); $__astroPHP_M[$t289 + 1] = chr(($t290 >> 8) & 255); $__astroPHP_M[$t289 + 2] = chr(($t290 >> 16) & 255); $__astroPHP_M[$t289 + 3] = chr(($t290 >> 24) & 255);
$t291 = $l3 + 72; if ($t291 < 0 || $t291 + 4 > $__astroPHP_N) __oob($t291);
$t292 = $l0 + 8; $t293 = unpack('V', $__astroPHP_M, $t291)[1]; if ($t292 < 0 || $t292 + 4 > $__astroPHP_N) __oob($t292);
$__astroPHP_M[$t292] = chr($t293 & 255); $__astroPHP_M[$t292 + 1] = chr(($t293 >> 8) & 255); $__astroPHP_M[$t292 + 2] = chr(($t293 >> 16) & 255); $__astroPHP_M[$t292 + 3] = chr(($t293 >> 24) & 255);
$t294 = $l3 + 64; if ($t294 < 0 || $t294 + 8 > $__astroPHP_N) __oob($t294);
$t295 = $l0; $t296 = unpack('P', $__astroPHP_M, $t294)[1]; if ($t295 < 0 || $t295 + 8 > $__astroPHP_N) __oob($t295);
__st64($__astroPHP_M, $t295, $t296);
$t297 = $l0 + 16; $t298 = (int)(($l8 !== 0)); if ($t297 < 0 || $t297 + 4 > $__astroPHP_N) __oob($t297);
$__astroPHP_M[$t297] = chr($t298 & 255); $__astroPHP_M[$t297 + 1] = chr(($t298 >> 8) & 255); $__astroPHP_M[$t297 + 2] = chr(($t298 >> 16) & 255); $__astroPHP_M[$t297 + 3] = chr(($t298 >> 24) & 255);
} while (false);
$t299 = $l2; if ($t299 < 0 || $t299 + 4 > $__astroPHP_N) __oob($t299);
$l8 = unpack('V', $__astroPHP_M, $t299)[1];
$t300 = ($l8 === 4294967294);
if ($t300) { break 1; }
$t301 = ($l8 === 4294967295);
if ($t301) { break 1; }
$t302 = ($l8 === 0);
if ($t302) { break 1; }
$t303 = $l2 + 4; if ($t303 < 0 || $t303 + 4 > $__astroPHP_N) __oob($t303);
C84::f84(unpack('V', $__astroPHP_M, $t303)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1871::f1871(1106380, 51, 1106552);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
