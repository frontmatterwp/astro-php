<?php
namespace AstroPHP\Internal\Generated;
final class C1009 {
public static function f1009($l0, $l1, $l2) {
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
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t2)[1]) === 0));
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = (unpack('V', $__astroPHP_M, $t3)[1]) ^ 1;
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
$t4 = $l5;
if ($t4) { break 1; }
$t5 = ((__popcnt($l2)) === 1);
if ($t5) { break 5; }
$t6 = ($l2 !== 10);
if ($t6) { break 4; }
$t7 = ($l4 === 4294967295);
if ($t7) { break 2; }
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
$l5 = ($l5) ? (((((unpack('V', $__astroPHP_M, $t8)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF) : 0;
break 3;
} while (false);
C87::f87();
$t10 = C83::f83(1, 1);
$l1 = $t10;
$t11 = ($l1 === 0);
if ($t11) { break 9; }
$t12 = $l0 + 8; $t13 = 1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 4; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = 1; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1; $t19 = 0; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
break 16;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l5 = (unpack('V', $__astroPHP_M, $t20)[1]) ? (($l1 + 8) & 0xFFFFFFFF) : 0;
} while (false);
do {
do {
$l5 = $l5;
$t21 = $l5;
if ($t21) { break 1; }
$l18 = 0.0;
break 2;
} while (false);
$t22 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l20 = (__clz32((unpack('V', $__astroPHP_M, $t22)[1])));
do {
do {
$t23 = ($l4 === 4294967295);
if ($t23) { break 1; }
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l5 = unpack('V', $__astroPHP_M, $t24)[1];
break 2;
} while (false);
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l5 = unpack('V', $__astroPHP_M, $t25)[1];
} while (false);
$l18 = __u64tof((__sub64(($l5 << (5 & 63)), $l20)));
} while (false);
$l5 = 0;
do {
$l18 = ceil((__fdiv($l18, (3.321928094887362))));
$t26 = ($l18 <= (-1.0));
if ($t26) { break 1; }
$l5 = 0;
$t27 = ($l18 >= (4294967296.0));
if ($t27) { break 1; }
$l5 = __trunc_u32($l18);
} while (false);
do {
do {
$l5 = $l5;
$t28 = (__s32($l5) >= __s32(0));
if ($t28) { break 1; }
$l5 = 0;
$l6 = 1;
break 2;
} while (false);
do {
do {
$t29 = $l5;
if ($t29) { break 1; }
$l2 = 1;
$l5 = 0;
break 2;
} while (false);
C87::f87();
do {
$t30 = C83::f83($l5, 1);
$l2 = $t30;
$t31 = $l2;
if ($t31) { break 1; }
$l2 = $l5;
$l5 = 1;
$l6 = 1;
break 3;
} while (false);
$l2 = $l2;
$l5 = $l5;
} while (false);
$l6 = 0;
} while (false);
$l5 = $l5;
$l2 = $l2;
$t32 = $l6;
if ($t32) { break 6; }
$t33 = $l3 + 20; $t34 = 0; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 16; $t36 = $l2; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l3 + 12; $t38 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
do {
do {
$t40 = ($l4 === 4294967295);
if ($t40) { break 1; }
$t41 = $l1 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l6 = unpack('V', $__astroPHP_M, $t41)[1];
$l1 = $l5;
$l2 = 4294967295;
do {
do {
$t42 = $l5;
if ($t42 === 0) { break 17; } elseif ($t42 === 1) { break 1; } else { break 2; }
} while (false);
$t43 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l4 = unpack('V', $__astroPHP_M, $t43)[1];
$l1 = 1;
break 3;
} while (false);
do {
do {
do {
$t44 = $l5;
if ($t44) { break 1; }
$l1 = 4;
$l4 = 0;
break 2;
} while (false);
C87::f87();
do {
$l4 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t45 = C83::f83($l4, 4);
$l1 = $t45;
$t46 = $l1;
if ($t46) { break 1; }
$l1 = $l4;
$l4 = 4;
$l2 = 1;
break 3;
} while (false);
$l1 = $l1;
$l4 = $l5;
} while (false);
$l2 = 0;
} while (false);
$l7 = $l4;
$l1 = $l1;
$t47 = $l2;
if ($t47) { break 7; }
do {
$t48 = $l5;
if ($t48) { break 1; }
$l4 = 0;
break 15;
} while (false);
$l4 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t49 = ($l4 === 0);
if ($t49) { break 13; }
__copy($__astroPHP_M, $l1, $l6, $l4);
break 13;
} while (false);
$l4 = $l5;
$t50 = $l1 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l1 = unpack('V', $__astroPHP_M, $t50)[1];
} while (false);
$l2 = 4294967295;
break 13;
} while (false);
$t51 = C1939::f1939((float)$l2);
$l18 = $t51;
do {
do {
$t52 = ($l4 === 4294967295);
if ($t52) { break 1; }
$t53 = $l1 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 8; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l5 = unpack('V', $__astroPHP_M, $t54)[1];
$l5 = ($l5) ? (((((unpack('V', $__astroPHP_M, $t53)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF) : 0;
break 2;
} while (false);
$t55 = $l1 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l5 = (unpack('V', $__astroPHP_M, $t55)[1]) ? (($l1 + 8) & 0xFFFFFFFF) : 0;
} while (false);
do {
do {
$l5 = $l5;
$t56 = $l5;
if ($t56) { break 1; }
$l19 = 0.0;
break 2;
} while (false);
$t57 = $l5; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l20 = (__clz32((unpack('V', $__astroPHP_M, $t57)[1])));
do {
do {
$t58 = ($l4 === 4294967295);
if ($t58) { break 1; }
$t59 = $l1 + 8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l5 = unpack('V', $__astroPHP_M, $t59)[1];
break 2;
} while (false);
$t60 = $l1 + 4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l5 = unpack('V', $__astroPHP_M, $t60)[1];
} while (false);
$l19 = __u64tof((__sub64(($l5 << (5 & 63)), $l20)));
} while (false);
$l5 = 0;
do {
$l18 = ceil((__fdiv($l19, $l18)));
$t61 = (((int)(($l18 > (-1.0)))) === 0);
if ($t61) { break 1; }
$l5 = 0;
$t62 = (((int)(($l18 < (4294967296.0)))) === 0);
if ($t62) { break 1; }
$l5 = __trunc_u32($l18);
} while (false);
do {
do {
$l5 = $l5;
$t63 = (__s32($l5) >= __s32(0));
if ($t63) { break 1; }
$l5 = 0;
$l7 = 1;
break 2;
} while (false);
do {
do {
$t64 = $l5;
if ($t64) { break 1; }
$l6 = 1;
$l5 = 0;
break 2;
} while (false);
C87::f87();
do {
$t65 = C83::f83($l5, 1);
$l6 = $t65;
$t66 = $l6;
if ($t66) { break 1; }
$l6 = $l5;
$l5 = 1;
$l7 = 1;
break 3;
} while (false);
$l6 = $l6;
$l5 = $l5;
} while (false);
$l7 = 0;
} while (false);
$l5 = $l5;
$l6 = $l6;
$t67 = $l7;
if ($t67) { break 3; }
$t68 = $l3 + 20; $t69 = 0; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l3 + 16; $t71 = $l6; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l3 + 12; $t73 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l5 = unpack('V', $__astroPHP_M, $t74)[1];
do {
do {
$t75 = ($l4 === 4294967295);
if ($t75) { break 1; }
$t76 = $l1 + 4; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l7 = unpack('V', $__astroPHP_M, $t76)[1];
$l1 = $l5;
$l6 = 4294967295;
do {
do {
$t77 = $l5;
if ($t77 === 0) { break 13; } elseif ($t77 === 1) { break 1; } else { break 2; }
} while (false);
$t78 = $l7; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l4 = unpack('V', $__astroPHP_M, $t78)[1];
$l1 = 1;
break 3;
} while (false);
do {
do {
do {
$t79 = $l5;
if ($t79) { break 1; }
$l1 = 4;
$l4 = 0;
break 2;
} while (false);
C87::f87();
do {
$l4 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t80 = C83::f83($l4, 4);
$l1 = $t80;
$t81 = $l1;
if ($t81) { break 1; }
$l1 = $l4;
$l4 = 4;
$l6 = 1;
break 3;
} while (false);
$l1 = $l1;
$l4 = $l5;
} while (false);
$l6 = 0;
} while (false);
$l8 = $l4;
$l1 = $l1;
$t82 = $l6;
if ($t82) { break 4; }
do {
$t83 = $l5;
if ($t83) { break 1; }
$l4 = 0;
break 11;
} while (false);
$l4 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t84 = ($l4 === 0);
if ($t84) { break 9; }
__copy($__astroPHP_M, $l1, $l7, $l4);
break 9;
} while (false);
$l4 = $l5;
$t85 = $l1 + 4; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l1 = unpack('V', $__astroPHP_M, $t85)[1];
} while (false);
$l6 = 4294967295;
break 9;
} while (false);
do {
$l5 = __clz32($l2);
$t86 = ($l5 === 31);
if ($t86) { break 1; }
do {
$l2 = (31 - $l5) & 0xFFFFFFFF;
$t87 = __remu(32, ($l2 & 255));
if ($t87) { break 1; }
C1010::f1010($l0, $l1, $l2);
break 14;
} while (false);
do {
do {
$t88 = ($l4 === 4294967295);
if ($t88) { break 1; }
$t89 = $l1 + 4; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = $l1 + 8; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l5 = unpack('V', $__astroPHP_M, $t90)[1];
$l5 = ($l5) ? (((((unpack('V', $__astroPHP_M, $t89)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF) : 0;
break 2;
} while (false);
$t91 = $l1 + 4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l5 = (unpack('V', $__astroPHP_M, $t91)[1]) ? (($l1 + 8) & 0xFFFFFFFF) : 0;
} while (false);
$l20 = 0;
do {
$l5 = $l5;
$t92 = ($l5 === 0);
if ($t92) { break 1; }
$t93 = $l5; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l20 = (__clz32((unpack('V', $__astroPHP_M, $t93)[1])));
do {
do {
$t94 = ($l4 === 4294967295);
if ($t94) { break 1; }
$t95 = $l1 + 8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l5 = unpack('V', $__astroPHP_M, $t95)[1];
break 2;
} while (false);
$t96 = $l1 + 4; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l5 = unpack('V', $__astroPHP_M, $t96)[1];
} while (false);
$l20 = __sub64(($l5 << (5 & 63)), $l20);
} while (false);
do {
do {
$l20 = $l20;
$l21 = $l2 & 255;
$l22 = __divu64($l20, $l21);
$l20 = __add64($l22, (((int)(((__sub64($l20, (__mul64($l22, $l21)))) !== 0)))));
$l5 = (__ltu64($l20, 4294967296)) ? (($l20 & 0xFFFFFFFF)) : 4294967295;
$t97 = (__s32($l5) >= __s32(0));
if ($t97) { break 1; }
$l5 = 0;
$l7 = 1;
break 2;
} while (false);
do {
do {
$t98 = $l5;
if ($t98) { break 1; }
$l6 = 1;
$l5 = 0;
break 2;
} while (false);
C87::f87();
do {
$t99 = C83::f83($l5, 1);
$l6 = $t99;
$t100 = $l6;
if ($t100) { break 1; }
$l6 = $l5;
$l5 = 1;
$l7 = 1;
break 3;
} while (false);
$l6 = $l6;
$l5 = $l5;
} while (false);
$l7 = 0;
} while (false);
$l5 = $l5;
$l6 = $l6;
do {
$t101 = $l7;
if ($t101) { break 1; }
$t102 = $l3 + 44; $t103 = 0; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 40; $t105 = $l6; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l3 + 36; $t107 = $l5; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
do {
do {
$t108 = ($l4 === 4294967295);
if ($t108) { break 1; }
$t109 = $l1 + 8; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l4 = ((unpack('V', $__astroPHP_M, $t109)[1]) << (2 & 31)) & 0xFFFFFFFF;
$t110 = $l1 + 4; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l5 = unpack('V', $__astroPHP_M, $t110)[1];
break 2;
} while (false);
$l4 = 0;
$l5 = 4;
$t111 = $l1 + 4; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = ((unpack('V', $__astroPHP_M, $t111)[1]) !== 1);
if ($t112) { break 1; }
$l4 = 4;
$l5 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l6 = $l5;
do {
$l1 = $l4;
$t113 = ($l1 === 0);
if ($t113) { break 1; }
$l9 = $l2 & 31;
$l10 = ((4294967295 << ($l2 & 31)) & 0xFFFFFFFF) ^ 4294967295;
$l11 = ($l6 + $l1) & 0xFFFFFFFF;
$l1 = ($l6 + 4) & 0xFFFFFFFF;
$l4 = 0;
$l5 = 0;
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l1;
$l1 = $l5;
$l8 = ($l1 + 32) & 0xFFFFFFFF;
$l5 = $l8;
$t114 = $l6; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l7 = unpack('V', $__astroPHP_M, $t114)[1];
$l4 = (($l7 << ($l1 & 31)) & 0xFFFFFFFF) | $l4;
do {
$t115 = $l8 & 255;
$l8 = $l2 & 255;
$t116 = ($t115 < $l8);
if ($t116) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l5;
$l4 = $l4;
do {
$t117 = $l3 + 44; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l5 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = $l3 + 36; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = ($l5 !== (unpack('V', $__astroPHP_M, $t118)[1]));
if ($t119) { break 1; }
C1856::f1856(($l3 + 36) & 0xFFFFFFFF);
} while (false);
$t120 = $l3 + 40; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = (((unpack('V', $__astroPHP_M, $t120)[1]) + $l5) & 0xFFFFFFFF); $t122 = $l4 & $l10; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255);
$t123 = $l3 + 44; $t124 = ($l5 + 1) & 0xFFFFFFFF; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$l6 = ($l1 - $l2) & 0xFFFFFFFF;
$l5 = $l6;
$l4 = ((($l1 & 255) > 32)) ? ($l7 >> ((($l2 - $l1) & 0xFFFFFFFF) & 31)) : ($l4 >> ($l9 & 31));
$t125 = (($l6 & 255) >= $l8);
if ($t125) { continue 1; }
break;
}
} while (false);
$l7 = (int)(($l12 === $l11));
$l1 = ($l12 + (($l7) ? 0 : 4)) & 0xFFFFFFFF;
$l13 = $l4;
$l4 = $l13;
$l8 = $l5;
$l5 = $l8;
$l6 = $l12;
$t126 = ($l7 === 0);
if ($t126) { continue 1; }
break;
}
$t127 = (($l8 & 255) === 0);
if ($t127) { break 1; }
do {
$t128 = $l3 + 44; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l1 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = $l3 + 36; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$t130 = ($l1 !== (unpack('V', $__astroPHP_M, $t129)[1]));
if ($t130) { break 1; }
C1856::f1856(($l3 + 36) & 0xFFFFFFFF);
} while (false);
$t131 = $l3 + 40; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$t132 = (((unpack('V', $__astroPHP_M, $t131)[1]) + $l1) & 0xFFFFFFFF); $t133 = $l13; if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255);
$t134 = $l3 + 44; $t135 = ($l1 + 1) & 0xFFFFFFFF; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
} while (false);
do {
$t136 = $l3 + 44; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l1 = unpack('V', $__astroPHP_M, $t136)[1];
$t137 = ($l1 === 0);
if ($t137) { break 1; }
$t138 = $l3 + 40; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$l2 = unpack('V', $__astroPHP_M, $t138)[1];
$t139 = ((((($l2 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) === 0);
if ($t139) { break 1; }
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l4 = ($l2 + $l1) & 0xFFFFFFFF;
$t140 = (($l4 + 4294967295) & 0xFFFFFFFF); if ($t140 < 0 || $t140 + 1 > $__astroPHP_N) __oob($t140);
$t141 = ord($__astroPHP_M[$t140]);
if ($t141) { break 2; }
$l5 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t142 = $l3 + 44; $t143 = $l5; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = ($l1 === 1);
if ($t144) { break 2; }
$l1 = $l5;
$t145 = ($l4 + 4294967294) & 0xFFFFFFFF;
if ($t145) { continue 1; }
break;
}
} while (false);
$t146 = $l3 + 44; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$t147 = $l0 + 8; $t148 = unpack('V', $__astroPHP_M, $t146)[1]; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l3 + 36; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
$t150 = $l0; $t151 = unpack('P', $__astroPHP_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
__st64($__astroPHP_M, $t150, $t151);
break 14;
} while (false);
C1851::f1851($l5, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1910::f1910(1105980);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l8, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l5, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l7, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l5, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1855::f1855(1, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l5;
} while (false);
$l1 = $l1;
$l6 = $l8;
} while (false);
$l14 = $l6;
$l15 = $l1;
$l16 = $l4;
do {
do {
do {
do {
do {
do {
$t152 = ($l2 >= 257);
if ($t152) { break 1; }
$l1 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t153 = $l1 + 1108628; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l9 = unpack('V', $__astroPHP_M, $t153)[1];
$t154 = $l1 + 1108624; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l1 = unpack('V', $__astroPHP_M, $t154)[1];
do {
$l4 = (int)(($l14 === 4294967295));
$t155 = ((($l4) ? $l15 : $l16) > 31);
if ($t155) { break 1; }
$t156 = $l3 + 24; $t157 = $l16; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
do {
$t158 = ($l4 === 0);
if ($t158) { break 1; }
$l1 = $l15;
$l4 = 4294967295;
$l5 = 1;
break 8;
} while (false);
$l16 = (int)(($l9 !== 0));
$l17 = ($l3 + 44) & 0xFFFFFFFF;
$t159 = $l3 + 24; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l4 = unpack('V', $__astroPHP_M, $t159)[1];
$l5 = $l15;
$l6 = $l14;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l5 = $l5;
do {
$l11 = $l4;
$l13 = (int)(($l11 > 1));
$t160 = $l13;
if ($t160) { break 1; }
$l7 = $l11;
$l8 = $l5;
$l10 = $l6;
break 8;
} while (false);
$t161 = $l3 + 44; $t162 = $l11; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l3 + 40; $t164 = $l5; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l3 + 36; $t166 = $l6; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = ($l1 === 0);
if ($t167) { break 4; }
do {
do {
$t168 = $l3 + 40; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l4 = unpack('V', $__astroPHP_M, $t168)[1];
$t169 = $l3 + 44; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$t170 = $l3 + 36; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t170)[1]) === 4294967295));
$l6 = ($l5) ? $l4 : (unpack('V', $__astroPHP_M, $t169)[1]);
$t171 = $l6;
if ($t171) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l10 = ((($l5) ? (($l4 & 1) ? $l17 : 4) : $l4) + 4294967292) & 0xFFFFFFFF;
$l4 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l6 = ($l10 + $l4) & 0xFFFFFFFF;
$t172 = $l6; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$t173 = $l6;
$l6 = unpack('V', $__astroPHP_M, $t172)[1];
$l7 = $l6 >> (16 & 31);
$l5 = __divu(($l7 | (($l5 << (16 & 31)) & 0xFFFFFFFF)), $l1);
$l6 = (((($l7 - (__mul32($l5, $l1))) & 0xFFFFFFFF) << (16 & 31)) & 0xFFFFFFFF) | ($l6 & 65535);
$l7 = __divu($l6, $l1);
$t174 = $t173; $t175 = $l7 | (($l5 << (16 & 31)) & 0xFFFFFFFF); if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$l8 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l4 = $l8;
$l6 = ($l6 - (__mul32($l7, $l1))) & 0xFFFFFFFF;
$l5 = $l6;
$l6 = $l6;
$t176 = $l8;
if ($t176) { continue 1; }
break;
}
} while (false);
$l4 = $l6;
C984::f984(($l3 + 36) & 0xFFFFFFFF);
$t177 = $l3 + 44; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l8 = unpack('V', $__astroPHP_M, $t177)[1];
$t178 = $l3 + 40; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$l10 = unpack('V', $__astroPHP_M, $t178)[1];
$t179 = $l3 + 36; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$l12 = unpack('V', $__astroPHP_M, $t179)[1];
do {
do {
$t180 = ($l9 === 0);
if ($t180) { break 1; }
$l5 = $l16;
$l6 = $l4;
$t181 = ($l2 === 0);
if ($t181) { break 2; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l5;
$l5 = $l6;
$l6 = __divu($l5, $l2);
$l7 = ($l5 - (__mul32($l6, $l2))) & 0xFFFFFFFF;
do {
$t182 = $l3 + 20; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$l5 = unpack('V', $__astroPHP_M, $t182)[1];
$t183 = $l3 + 12; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$t184 = ($l5 !== (unpack('V', $__astroPHP_M, $t183)[1]));
if ($t184) { break 1; }
C1856::f1856(($l3 + 12) & 0xFFFFFFFF);
} while (false);
$t185 = $l3 + 16; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$t186 = (((unpack('V', $__astroPHP_M, $t185)[1]) + $l5) & 0xFFFFFFFF); $t187 = $l7; if ($t186 < 0 || $t186 + 1 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255);
$t188 = $l3 + 20; $t189 = ($l5 + 1) & 0xFFFFFFFF; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = $l6;
$t190 = ($l4 < $l9);
if ($t190) { continue 1; }
break;
}
} while (false);
$l4 = $l8;
$l5 = $l10;
$l6 = $l12;
$l7 = $l8;
$l8 = $l10;
$l10 = 4294967295;
$t191 = ($l12 !== 4294967295);
if ($t191) { continue 2; }
break 8;
} while (false);
break;
}
$t192 = $l3 + 24; $t193 = $l11; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255); $__astroPHP_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroPHP_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroPHP_M[$t192 + 3] = chr(($t193 >> 24) & 255);
C1910::f1910(1106204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C87::f87();
$t194 = C83::f83(512, 4);
$l4 = $t194;
$l6 = ($l4) ? 32 : 4;
$l5 = ($l4) ? $l4 : 512;
$t195 = ($l4 === 0);
if ($t195) { break 3; }
$t196 = $l5 + 12; $t197 = $l9; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroPHP_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroPHP_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l5 + 8; $t199 = $l1; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l5; $t201 = 4294967295; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l5 + 4; $t203 = (int)(($l1 !== 0)); if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255); $__astroPHP_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroPHP_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroPHP_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l3 + 28; $t205 = $l5; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$__astroPHP_M[$t204] = chr($t205 & 255); $__astroPHP_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroPHP_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroPHP_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l3 + 24; $t207 = $l6; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l3 + 32; $t209 = 1; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255); $__astroPHP_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroPHP_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroPHP_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$l13 = ((((($l14 === 4294967295)) ? $l15 : $l16) >> (1 & 31)) + 1) & 0xFFFFFFFF;
$l7 = 16;
$l4 = 2;
$l6 = $l5;
$l8 = $l6;
$l10 = ($l5 + 16) & 0xFFFFFFFF;
$l12 = 1;
$l6 = $l6;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l6;
$l12 = $l12;
$l5 = $l10;
$l4 = $l4;
$l7 = $l7;
do {
do {
$l6 = $l8;
$t210 = $l6; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$t211 = ((unpack('V', $__astroPHP_M, $t210)[1]) === 4294967295);
if ($t211) { break 1; }
$t212 = (($l5 + 4294967288) & 0xFFFFFFFF); if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$l8 = unpack('V', $__astroPHP_M, $t212)[1];
break 2;
} while (false);
$t213 = (($l5 + 4294967284) & 0xFFFFFFFF); if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$l8 = unpack('V', $__astroPHP_M, $t213)[1];
} while (false);
$t214 = ($l8 > $l13);
if ($t214) { break 2; }
C980::f980(($l3 + 36) & 0xFFFFFFFF, $l6, $l6);
$t215 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$l8 = ((unpack('V', $__astroPHP_M, $t215)[1]) << (1 & 31)) & 0xFFFFFFFF;
do {
$t216 = $l3 + 24; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$t217 = ((($l4 + 4294967295) & 0xFFFFFFFF) !== (unpack('V', $__astroPHP_M, $t216)[1]));
if ($t217) { break 1; }
C989::f989(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$t218 = $l3 + 28; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$l6 = unpack('V', $__astroPHP_M, $t218)[1];
$l5 = ($l6 + $l7) & 0xFFFFFFFF;
$t219 = $l3 + 36; if ($t219 < 0 || $t219 + 8 > $__astroPHP_N) __oob($t219);
$t220 = $l5; $t221 = unpack('P', $__astroPHP_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroPHP_N) __oob($t220);
__st64($__astroPHP_M, $t220, $t221);
$t222 = $l3 + 44; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$t223 = $l5 + 8; $t224 = unpack('V', $__astroPHP_M, $t222)[1]; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255); $__astroPHP_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroPHP_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroPHP_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = (($l5 + 12) & 0xFFFFFFFF); $t226 = $l8; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
$t227 = $l3 + 32; $t228 = $l4; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255); $__astroPHP_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroPHP_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroPHP_M[$t227 + 3] = chr(($t228 >> 24) & 255);
do {
$t229 = ($l4 === 0);
if ($t229) { break 1; }
$l7 = ($l7 + 16) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l10 = ($l6 + (($l12 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ($l10 + 4294967280) & 0xFFFFFFFF;
$l10 = $l10;
$l12 = $l12;
$l6 = $l6;
$t230 = $l5;
if ($t230) { continue 2; }
} while (false);
break;
}
C1902::f1902(1105996);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t231 = $l3 + 44; $t232 = $l16; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$__astroPHP_M[$t231] = chr($t232 & 255); $__astroPHP_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroPHP_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroPHP_M[$t231 + 3] = chr(($t232 >> 24) & 255);
$t233 = $l3 + 40; $t234 = $l15; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$__astroPHP_M[$t233] = chr($t234 & 255); $__astroPHP_M[$t233 + 1] = chr(($t234 >> 8) & 255); $__astroPHP_M[$t233 + 2] = chr(($t234 >> 16) & 255); $__astroPHP_M[$t233 + 3] = chr(($t234 >> 24) & 255);
$t235 = $l3 + 36; $t236 = $l14; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$__astroPHP_M[$t235] = chr($t236 & 255); $__astroPHP_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroPHP_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroPHP_M[$t235 + 3] = chr(($t236 >> 24) & 255);
$l6 = ($l4 + 4294967295) & 0xFFFFFFFF;
C1011::f1011(($l3 + 36) & 0xFFFFFFFF, $l1, $l9, $l11, $l6, ($l4 + 4294967294) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF, $l2);
$t237 = $l3 + 20; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$l1 = unpack('V', $__astroPHP_M, $t237)[1];
$t238 = ($l1 === 0);
if ($t238) { break 4; }
$t239 = $l3 + 16; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$l2 = unpack('V', $__astroPHP_M, $t239)[1];
$t240 = ((((($l2 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) === 0);
if ($t240) { break 4; }
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l4 = ($l2 + $l1) & 0xFFFFFFFF;
$t241 = (($l4 + 4294967295) & 0xFFFFFFFF); if ($t241 < 0 || $t241 + 1 > $__astroPHP_N) __oob($t241);
$t242 = ord($__astroPHP_M[$t241]);
if ($t242) { break 5; }
$l5 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t243 = $l3 + 20; $t244 = $l5; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$__astroPHP_M[$t243] = chr($t244 & 255); $__astroPHP_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroPHP_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroPHP_M[$t243 + 3] = chr(($t244 >> 24) & 255);
$t245 = ($l1 === 1);
if ($t245) { break 5; }
$l1 = $l5;
$t246 = ($l4 + 4294967294) & 0xFFFFFFFF;
if ($t246) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l2, 257, 1106012);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t247 = $l3 + 24; $t248 = $l11; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
C1871::f1871(1106380, 51, 1106552);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l6, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t249 = $l3 + 20; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$t250 = $l0 + 8; $t251 = unpack('V', $__astroPHP_M, $t249)[1]; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$__astroPHP_M[$t250] = chr($t251 & 255); $__astroPHP_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroPHP_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroPHP_M[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l3 + 12; if ($t252 < 0 || $t252 + 8 > $__astroPHP_N) __oob($t252);
$t253 = $l0; $t254 = unpack('P', $__astroPHP_M, $t252)[1]; if ($t253 < 0 || $t253 + 8 > $__astroPHP_N) __oob($t253);
__st64($__astroPHP_M, $t253, $t254);
$l1 = $l11;
$l4 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l4;
do {
$l1 = $l1;
$t255 = $l1; if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$l4 = unpack('V', $__astroPHP_M, $t255)[1];
$t256 = ($l4 === 4294967295);
if ($t256) { break 1; }
$t257 = ($l4 === 0);
if ($t257) { break 1; }
$t258 = (($l1 + 4) & 0xFFFFFFFF); if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
C84::f84(unpack('V', $__astroPHP_M, $t258)[1], ($l4 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l4 = $l5;
$t259 = $l5;
if ($t259) { continue 1; }
break;
}
$t260 = $l3 + 24; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$l1 = unpack('V', $__astroPHP_M, $t260)[1];
$t261 = ($l1 === 0);
if ($t261) { break 6; }
C84::f84($l11, ($l1 << (4 & 31)) & 0xFFFFFFFF, 4);
break 6;
} while (false);
$t262 = $l3 + 24; $t263 = $l7; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$__astroPHP_M[$t262] = chr($t263 & 255); $__astroPHP_M[$t262 + 1] = chr(($t263 >> 8) & 255); $__astroPHP_M[$t262 + 2] = chr(($t263 >> 16) & 255); $__astroPHP_M[$t262 + 3] = chr(($t263 >> 24) & 255);
$l1 = $l8;
$l4 = $l10;
$l5 = $l13;
} while (false);
$l8 = $l4;
do {
do {
$l7 = $l1;
$t264 = $l3 + 24; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$l1 = $l5;
$t265 = ((($l1) ? $l7 : (unpack('V', $__astroPHP_M, $t264)[1])) === 0);
if ($t265) { break 1; }
do {
$t266 = (($l1) ? (($l7 & 1) ? (($l3 + 24) & 0xFFFFFFFF) : 4) : $l7); if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$l1 = unpack('V', $__astroPHP_M, $t266)[1];
$t267 = ($l1 === 0);
if ($t267) { break 1; }
$t268 = ($l2 === 0);
if ($t268) { break 3; }
$l4 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l4;
$l5 = __divu($l1, $l2);
$l6 = ($l1 - (__mul32($l5, $l2))) & 0xFFFFFFFF;
do {
$t269 = $l3 + 20; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$l4 = unpack('V', $__astroPHP_M, $t269)[1];
$t270 = $l3 + 12; if ($t270 < 0 || $t270 + 4 > $__astroPHP_N) __oob($t270);
$t271 = ($l4 !== (unpack('V', $__astroPHP_M, $t270)[1]));
if ($t271) { break 1; }
C1856::f1856(($l3 + 12) & 0xFFFFFFFF);
} while (false);
$t272 = $l3 + 16; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$t273 = (((unpack('V', $__astroPHP_M, $t272)[1]) + $l4) & 0xFFFFFFFF); $t274 = $l6; if ($t273 < 0 || $t273 + 1 > $__astroPHP_N) __oob($t273);
$__astroPHP_M[$t273] = chr($t274 & 255);
$t275 = $l3 + 20; $t276 = ($l4 + 1) & 0xFFFFFFFF; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$__astroPHP_M[$t275] = chr($t276 & 255); $__astroPHP_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroPHP_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroPHP_M[$t275 + 3] = chr(($t276 >> 24) & 255);
$l4 = $l5;
$t277 = ($l2 <= $l1);
if ($t277) { continue 1; }
break;
}
} while (false);
do {
$t278 = ((($l8 + 4294967295) & 0xFFFFFFFF) > 4294967293);
if ($t278) { break 1; }
C84::f84($l7, ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t279 = $l3 + 20; if ($t279 < 0 || $t279 + 4 > $__astroPHP_N) __oob($t279);
$t280 = $l0 + 8; $t281 = unpack('V', $__astroPHP_M, $t279)[1]; if ($t280 < 0 || $t280 + 4 > $__astroPHP_N) __oob($t280);
$__astroPHP_M[$t280] = chr($t281 & 255); $__astroPHP_M[$t280 + 1] = chr(($t281 >> 8) & 255); $__astroPHP_M[$t280 + 2] = chr(($t281 >> 16) & 255); $__astroPHP_M[$t280 + 3] = chr(($t281 >> 24) & 255);
$t282 = $l3 + 12; if ($t282 < 0 || $t282 + 8 > $__astroPHP_N) __oob($t282);
$t283 = $l0; $t284 = unpack('P', $__astroPHP_M, $t282)[1]; if ($t283 < 0 || $t283 + 8 > $__astroPHP_N) __oob($t283);
__st64($__astroPHP_M, $t283, $t284);
break 6;
} while (false);
C1881::f1881(0, 0, 1106172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1910::f1910(1106188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l5;
} while (false);
$l1 = $l1;
$l2 = $l7;
} while (false);
do {
do {
do {
$l12 = $l1;
$l11 = $l4;
$l13 = $l2;
$l1 = (int)(($l13 === 4294967295));
$t285 = ((($l1) ? $l12 : $l11) > 31);
if ($t285) { break 1; }
$t286 = $l3 + 24; $t287 = $l11; if ($t286 < 0 || $t286 + 4 > $__astroPHP_N) __oob($t286);
$__astroPHP_M[$t286] = chr($t287 & 255); $__astroPHP_M[$t286 + 1] = chr(($t287 >> 8) & 255); $__astroPHP_M[$t286 + 2] = chr(($t287 >> 16) & 255); $__astroPHP_M[$t286 + 3] = chr(($t287 >> 24) & 255);
do {
$t288 = ($l1 === 0);
if ($t288) { break 1; }
$l1 = $l12;
$l4 = 4294967295;
$l5 = 1;
break 4;
} while (false);
$l10 = ($l3 + 44) & 0xFFFFFFFF;
$t289 = $l3 + 24; if ($t289 < 0 || $t289 + 4 > $__astroPHP_N) __oob($t289);
$l7 = unpack('V', $__astroPHP_M, $t289)[1];
$l1 = $l12;
$l4 = $l13;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l1 = $l1;
do {
$l5 = $l7;
$l9 = (int)(($l5 > 1));
$t290 = $l9;
if ($t290) { break 1; }
$l5 = $l5;
$l2 = $l1;
$l8 = $l4;
break 4;
} while (false);
$t291 = $l3 + 40; $t292 = $l1; if ($t291 < 0 || $t291 + 4 > $__astroPHP_N) __oob($t291);
$__astroPHP_M[$t291] = chr($t292 & 255); $__astroPHP_M[$t291 + 1] = chr(($t292 >> 8) & 255); $__astroPHP_M[$t291 + 2] = chr(($t292 >> 16) & 255); $__astroPHP_M[$t291 + 3] = chr(($t292 >> 24) & 255);
$t293 = $l3 + 36; $t294 = $l4; if ($t293 < 0 || $t293 + 4 > $__astroPHP_N) __oob($t293);
$__astroPHP_M[$t293] = chr($t294 & 255); $__astroPHP_M[$t293 + 1] = chr(($t294 >> 8) & 255); $__astroPHP_M[$t293 + 2] = chr(($t294 >> 16) & 255); $__astroPHP_M[$t293 + 3] = chr(($t294 >> 24) & 255);
$t295 = $l3 + 44; $t296 = $l5; if ($t295 < 0 || $t295 + 4 > $__astroPHP_N) __oob($t295);
$__astroPHP_M[$t295] = chr($t296 & 255); $__astroPHP_M[$t295 + 1] = chr(($t296 >> 8) & 255); $__astroPHP_M[$t295 + 2] = chr(($t296 >> 16) & 255); $__astroPHP_M[$t295 + 3] = chr(($t296 >> 24) & 255);
do {
do {
$l4 = (int)(($l4 === 4294967295));
$l5 = ($l4) ? $l1 : $l5;
$t297 = $l5;
if ($t297) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l7 = ((($l4) ? (($l1 & 1) ? $l10 : 4) : $l1) + 4294967292) & 0xFFFFFFFF;
$l1 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l5 = ($l7 + $l1) & 0xFFFFFFFF;
$t298 = $l5; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$t299 = $l5;
$l5 = unpack('V', $__astroPHP_M, $t298)[1];
$l2 = $l5 >> (16 & 31);
$l4 = __divu(($l2 | (($l4 << (16 & 31)) & 0xFFFFFFFF)), 10000);
$l5 = (((($l2 - (__mul32($l4, 10000))) & 0xFFFFFFFF) << (16 & 31)) & 0xFFFFFFFF) | ($l5 & 65535);
$l2 = __divu($l5, 10000);
$t300 = $t299; $t301 = $l2 | (($l4 << (16 & 31)) & 0xFFFFFFFF); if ($t300 < 0 || $t300 + 4 > $__astroPHP_N) __oob($t300);
$__astroPHP_M[$t300] = chr($t301 & 255); $__astroPHP_M[$t300 + 1] = chr(($t301 >> 8) & 255); $__astroPHP_M[$t300 + 2] = chr(($t301 >> 16) & 255); $__astroPHP_M[$t300 + 3] = chr(($t301 >> 24) & 255);
$l6 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l1 = $l6;
$l5 = ($l5 - (__mul32($l2, 10000))) & 0xFFFFFFFF;
$l4 = $l5;
$l5 = $l5;
$t302 = $l6;
if ($t302) { continue 1; }
break;
}
} while (false);
$l4 = $l5;
$l8 = __divu($l4, 10);
$l7 = ($l4 - (__mul32($l8, 10))) & 0xFFFFFFFF;
C984::f984(($l3 + 36) & 0xFFFFFFFF);
$t303 = $l3 + 44; if ($t303 < 0 || $t303 + 4 > $__astroPHP_N) __oob($t303);
$l5 = unpack('V', $__astroPHP_M, $t303)[1];
$t304 = $l3 + 40; if ($t304 < 0 || $t304 + 4 > $__astroPHP_N) __oob($t304);
$l2 = unpack('V', $__astroPHP_M, $t304)[1];
$t305 = $l3 + 36; if ($t305 < 0 || $t305 + 4 > $__astroPHP_N) __oob($t305);
$l6 = unpack('V', $__astroPHP_M, $t305)[1];
do {
$t306 = $l3 + 20; if ($t306 < 0 || $t306 + 4 > $__astroPHP_N) __oob($t306);
$l1 = unpack('V', $__astroPHP_M, $t306)[1];
$t307 = $l3 + 12; if ($t307 < 0 || $t307 + 4 > $__astroPHP_N) __oob($t307);
$t308 = ($l1 !== (unpack('V', $__astroPHP_M, $t307)[1]));
if ($t308) { break 1; }
C1856::f1856(($l3 + 12) & 0xFFFFFFFF);
} while (false);
$t309 = $l3 + 16; if ($t309 < 0 || $t309 + 4 > $__astroPHP_N) __oob($t309);
$t310 = (((unpack('V', $__astroPHP_M, $t309)[1]) + $l1) & 0xFFFFFFFF); $t311 = $l7; if ($t310 < 0 || $t310 + 1 > $__astroPHP_N) __oob($t310);
$__astroPHP_M[$t310] = chr($t311 & 255);
$l7 = ($l1 + 1) & 0xFFFFFFFF;
$t312 = $l3 + 20; $t313 = $l7; if ($t312 < 0 || $t312 + 4 > $__astroPHP_N) __oob($t312);
$__astroPHP_M[$t312] = chr($t313 & 255); $__astroPHP_M[$t312 + 1] = chr(($t313 >> 8) & 255); $__astroPHP_M[$t312 + 2] = chr(($t313 >> 16) & 255); $__astroPHP_M[$t312 + 3] = chr(($t313 >> 24) & 255);
$l8 = __remu($l8, 10);
do {
$t314 = $l3 + 12; if ($t314 < 0 || $t314 + 4 > $__astroPHP_N) __oob($t314);
$t315 = ($l7 !== (unpack('V', $__astroPHP_M, $t314)[1]));
if ($t315) { break 1; }
C1856::f1856(($l3 + 12) & 0xFFFFFFFF);
} while (false);
$t316 = $l3 + 16; if ($t316 < 0 || $t316 + 4 > $__astroPHP_N) __oob($t316);
$t317 = (((unpack('V', $__astroPHP_M, $t316)[1]) + $l7) & 0xFFFFFFFF); $t318 = $l8; if ($t317 < 0 || $t317 + 1 > $__astroPHP_N) __oob($t317);
$__astroPHP_M[$t317] = chr($t318 & 255);
$l7 = ($l1 + 2) & 0xFFFFFFFF;
$t319 = $l3 + 20; $t320 = $l7; if ($t319 < 0 || $t319 + 4 > $__astroPHP_N) __oob($t319);
$__astroPHP_M[$t319] = chr($t320 & 255); $__astroPHP_M[$t319 + 1] = chr(($t320 >> 8) & 255); $__astroPHP_M[$t319 + 2] = chr(($t320 >> 16) & 255); $__astroPHP_M[$t319 + 3] = chr(($t320 >> 24) & 255);
$l8 = __remu((__divu($l4, 100)), 10);
do {
$t321 = $l3 + 12; if ($t321 < 0 || $t321 + 4 > $__astroPHP_N) __oob($t321);
$t322 = ($l7 !== (unpack('V', $__astroPHP_M, $t321)[1]));
if ($t322) { break 1; }
C1856::f1856(($l3 + 12) & 0xFFFFFFFF);
} while (false);
$t323 = $l3 + 16; if ($t323 < 0 || $t323 + 4 > $__astroPHP_N) __oob($t323);
$t324 = (((unpack('V', $__astroPHP_M, $t323)[1]) + $l7) & 0xFFFFFFFF); $t325 = $l8; if ($t324 < 0 || $t324 + 1 > $__astroPHP_N) __oob($t324);
$__astroPHP_M[$t324] = chr($t325 & 255);
$l7 = ($l1 + 3) & 0xFFFFFFFF;
$t326 = $l3 + 20; $t327 = $l7; if ($t326 < 0 || $t326 + 4 > $__astroPHP_N) __oob($t326);
$__astroPHP_M[$t326] = chr($t327 & 255); $__astroPHP_M[$t326 + 1] = chr(($t327 >> 8) & 255); $__astroPHP_M[$t326 + 2] = chr(($t327 >> 16) & 255); $__astroPHP_M[$t326 + 3] = chr(($t327 >> 24) & 255);
$l4 = __remu((__divu($l4, 1000)), 10);
do {
$t328 = $l3 + 12; if ($t328 < 0 || $t328 + 4 > $__astroPHP_N) __oob($t328);
$t329 = ($l7 !== (unpack('V', $__astroPHP_M, $t328)[1]));
if ($t329) { break 1; }
C1856::f1856(($l3 + 12) & 0xFFFFFFFF);
} while (false);
$t330 = $l3 + 16; if ($t330 < 0 || $t330 + 4 > $__astroPHP_N) __oob($t330);
$t331 = (((unpack('V', $__astroPHP_M, $t330)[1]) + $l7) & 0xFFFFFFFF); $t332 = $l4; if ($t331 < 0 || $t331 + 1 > $__astroPHP_N) __oob($t331);
$__astroPHP_M[$t331] = chr($t332 & 255);
$t333 = $l3 + 20; $t334 = ($l1 + 4) & 0xFFFFFFFF; if ($t333 < 0 || $t333 + 4 > $__astroPHP_N) __oob($t333);
$__astroPHP_M[$t333] = chr($t334 & 255); $__astroPHP_M[$t333 + 1] = chr(($t334 >> 8) & 255); $__astroPHP_M[$t333 + 2] = chr(($t334 >> 16) & 255); $__astroPHP_M[$t333 + 3] = chr(($t334 >> 24) & 255);
$l7 = $l5;
$l1 = $l2;
$l4 = $l6;
$l5 = $l5;
$l2 = $l2;
$l8 = 4294967295;
$t335 = ($l6 !== 4294967295);
if ($t335) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C87::f87();
$t336 = C83::f83(512, 4);
$l1 = $t336;
$l5 = ($l1) ? 32 : 4;
$l4 = ($l1) ? $l1 : 512;
do {
do {
$t337 = ($l1 === 0);
if ($t337) { break 1; }
$t338 = $l4 + 8; $t339 = 17179879184; if ($t338 < 0 || $t338 + 8 > $__astroPHP_N) __oob($t338);
__st64($__astroPHP_M, $t338, $t339);
$t340 = $l4; $t341 = 8589934591; if ($t340 < 0 || $t340 + 8 > $__astroPHP_N) __oob($t340);
__st64($__astroPHP_M, $t340, $t341);
$t342 = $l3 + 32; $t343 = 1; if ($t342 < 0 || $t342 + 4 > $__astroPHP_N) __oob($t342);
$__astroPHP_M[$t342] = chr($t343 & 255); $__astroPHP_M[$t342 + 1] = chr(($t343 >> 8) & 255); $__astroPHP_M[$t342 + 2] = chr(($t343 >> 16) & 255); $__astroPHP_M[$t342 + 3] = chr(($t343 >> 24) & 255);
$t344 = $l3 + 28; $t345 = $l4; if ($t344 < 0 || $t344 + 4 > $__astroPHP_N) __oob($t344);
$__astroPHP_M[$t344] = chr($t345 & 255); $__astroPHP_M[$t344 + 1] = chr(($t345 >> 8) & 255); $__astroPHP_M[$t344 + 2] = chr(($t345 >> 16) & 255); $__astroPHP_M[$t344 + 3] = chr(($t345 >> 24) & 255);
$t346 = $l3 + 24; $t347 = $l5; if ($t346 < 0 || $t346 + 4 > $__astroPHP_N) __oob($t346);
$__astroPHP_M[$t346] = chr($t347 & 255); $__astroPHP_M[$t346 + 1] = chr(($t347 >> 8) & 255); $__astroPHP_M[$t346 + 2] = chr(($t347 >> 16) & 255); $__astroPHP_M[$t346 + 3] = chr(($t347 >> 24) & 255);
$l10 = ((((($l13 === 4294967295)) ? $l12 : $l11) >> (1 & 31)) + 1) & 0xFFFFFFFF;
$l2 = 16;
$l1 = 2;
$l5 = $l4;
$l6 = $l5;
$l7 = ($l4 + 16) & 0xFFFFFFFF;
$l8 = 1;
$l5 = $l5;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l5;
$l8 = $l8;
$l4 = $l7;
$l1 = $l1;
$l2 = $l2;
do {
do {
$l5 = $l6;
$t348 = $l5; if ($t348 < 0 || $t348 + 4 > $__astroPHP_N) __oob($t348);
$t349 = ((unpack('V', $__astroPHP_M, $t348)[1]) === 4294967295);
if ($t349) { break 1; }
$t350 = (($l4 + 4294967288) & 0xFFFFFFFF); if ($t350 < 0 || $t350 + 4 > $__astroPHP_N) __oob($t350);
$l6 = unpack('V', $__astroPHP_M, $t350)[1];
break 2;
} while (false);
$t351 = (($l4 + 4294967284) & 0xFFFFFFFF); if ($t351 < 0 || $t351 + 4 > $__astroPHP_N) __oob($t351);
$l6 = unpack('V', $__astroPHP_M, $t351)[1];
} while (false);
$t352 = ($l6 > $l10);
if ($t352) { break 2; }
C980::f980(($l3 + 36) & 0xFFFFFFFF, $l5, $l5);
$t353 = (($l4 + 4294967292) & 0xFFFFFFFF); if ($t353 < 0 || $t353 + 4 > $__astroPHP_N) __oob($t353);
$l6 = ((unpack('V', $__astroPHP_M, $t353)[1]) << (1 & 31)) & 0xFFFFFFFF;
do {
$t354 = $l3 + 24; if ($t354 < 0 || $t354 + 4 > $__astroPHP_N) __oob($t354);
$t355 = ((($l1 + 4294967295) & 0xFFFFFFFF) !== (unpack('V', $__astroPHP_M, $t354)[1]));
if ($t355) { break 1; }
C989::f989(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$t356 = $l3 + 28; if ($t356 < 0 || $t356 + 4 > $__astroPHP_N) __oob($t356);
$l5 = unpack('V', $__astroPHP_M, $t356)[1];
$l4 = ($l5 + $l2) & 0xFFFFFFFF;
$t357 = $l3 + 36; if ($t357 < 0 || $t357 + 8 > $__astroPHP_N) __oob($t357);
$t358 = $l4; $t359 = unpack('P', $__astroPHP_M, $t357)[1]; if ($t358 < 0 || $t358 + 8 > $__astroPHP_N) __oob($t358);
__st64($__astroPHP_M, $t358, $t359);
$t360 = $l3 + 44; if ($t360 < 0 || $t360 + 4 > $__astroPHP_N) __oob($t360);
$t361 = $l4 + 8; $t362 = unpack('V', $__astroPHP_M, $t360)[1]; if ($t361 < 0 || $t361 + 4 > $__astroPHP_N) __oob($t361);
$__astroPHP_M[$t361] = chr($t362 & 255); $__astroPHP_M[$t361 + 1] = chr(($t362 >> 8) & 255); $__astroPHP_M[$t361 + 2] = chr(($t362 >> 16) & 255); $__astroPHP_M[$t361 + 3] = chr(($t362 >> 24) & 255);
$t363 = (($l4 + 12) & 0xFFFFFFFF); $t364 = $l6; if ($t363 < 0 || $t363 + 4 > $__astroPHP_N) __oob($t363);
$__astroPHP_M[$t363] = chr($t364 & 255); $__astroPHP_M[$t363 + 1] = chr(($t364 >> 8) & 255); $__astroPHP_M[$t363 + 2] = chr(($t364 >> 16) & 255); $__astroPHP_M[$t363 + 3] = chr(($t364 >> 24) & 255);
$t365 = $l3 + 32; $t366 = $l1; if ($t365 < 0 || $t365 + 4 > $__astroPHP_N) __oob($t365);
$__astroPHP_M[$t365] = chr($t366 & 255); $__astroPHP_M[$t365 + 1] = chr(($t366 >> 8) & 255); $__astroPHP_M[$t365 + 2] = chr(($t366 >> 16) & 255); $__astroPHP_M[$t365 + 3] = chr(($t366 >> 24) & 255);
do {
$t367 = ($l1 === 0);
if ($t367) { break 1; }
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = ($l5 + (($l8 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = ($l7 + 4294967280) & 0xFFFFFFFF;
$l7 = $l7;
$l8 = $l8;
$l5 = $l5;
$t368 = $l4;
if ($t368) { continue 2; }
} while (false);
break;
}
C1902::f1902(1105996);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t369 = $l3 + 44; $t370 = $l11; if ($t369 < 0 || $t369 + 4 > $__astroPHP_N) __oob($t369);
$__astroPHP_M[$t369] = chr($t370 & 255); $__astroPHP_M[$t369 + 1] = chr(($t370 >> 8) & 255); $__astroPHP_M[$t369 + 2] = chr(($t370 >> 16) & 255); $__astroPHP_M[$t369 + 3] = chr(($t370 >> 24) & 255);
$t371 = $l3 + 40; $t372 = $l12; if ($t371 < 0 || $t371 + 4 > $__astroPHP_N) __oob($t371);
$__astroPHP_M[$t371] = chr($t372 & 255); $__astroPHP_M[$t371 + 1] = chr(($t372 >> 8) & 255); $__astroPHP_M[$t371 + 2] = chr(($t372 >> 16) & 255); $__astroPHP_M[$t371 + 3] = chr(($t372 >> 24) & 255);
$t373 = $l3 + 36; $t374 = $l13; if ($t373 < 0 || $t373 + 4 > $__astroPHP_N) __oob($t373);
$__astroPHP_M[$t373] = chr($t374 & 255); $__astroPHP_M[$t373 + 1] = chr(($t374 >> 8) & 255); $__astroPHP_M[$t373 + 2] = chr(($t374 >> 16) & 255); $__astroPHP_M[$t373 + 3] = chr(($t374 >> 24) & 255);
$l6 = ($l1 + 4294967295) & 0xFFFFFFFF;
C1011::f1011(($l3 + 36) & 0xFFFFFFFF, 10000, 4, $l9, $l6, ($l1 + 4294967294) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF, 10);
$t375 = $l3 + 20; if ($t375 < 0 || $t375 + 4 > $__astroPHP_N) __oob($t375);
$l1 = unpack('V', $__astroPHP_M, $t375)[1];
$t376 = ($l1 === 0);
if ($t376) { break 2; }
$t377 = $l3 + 16; if ($t377 < 0 || $t377 + 4 > $__astroPHP_N) __oob($t377);
$l2 = unpack('V', $__astroPHP_M, $t377)[1];
$t378 = ((((($l2 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) === 0);
if ($t378) { break 2; }
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l4 = ($l2 + $l1) & 0xFFFFFFFF;
$t379 = (($l4 + 4294967295) & 0xFFFFFFFF); if ($t379 < 0 || $t379 + 1 > $__astroPHP_N) __oob($t379);
$t380 = ord($__astroPHP_M[$t379]);
if ($t380) { break 3; }
$l5 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t381 = $l3 + 20; $t382 = $l5; if ($t381 < 0 || $t381 + 4 > $__astroPHP_N) __oob($t381);
$__astroPHP_M[$t381] = chr($t382 & 255); $__astroPHP_M[$t381 + 1] = chr(($t382 >> 8) & 255); $__astroPHP_M[$t381 + 2] = chr(($t382 >> 16) & 255); $__astroPHP_M[$t381 + 3] = chr(($t382 >> 24) & 255);
$t383 = ($l1 === 1);
if ($t383) { break 3; }
$l1 = $l5;
$t384 = ($l4 + 4294967294) & 0xFFFFFFFF;
if ($t384) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l5, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t385 = $l3 + 20; if ($t385 < 0 || $t385 + 4 > $__astroPHP_N) __oob($t385);
$t386 = $l0 + 8; $t387 = unpack('V', $__astroPHP_M, $t385)[1]; if ($t386 < 0 || $t386 + 4 > $__astroPHP_N) __oob($t386);
$__astroPHP_M[$t386] = chr($t387 & 255); $__astroPHP_M[$t386 + 1] = chr(($t387 >> 8) & 255); $__astroPHP_M[$t386 + 2] = chr(($t387 >> 16) & 255); $__astroPHP_M[$t386 + 3] = chr(($t387 >> 24) & 255);
$t388 = $l3 + 12; if ($t388 < 0 || $t388 + 8 > $__astroPHP_N) __oob($t388);
$t389 = $l0; $t390 = unpack('P', $__astroPHP_M, $t388)[1]; if ($t389 < 0 || $t389 + 8 > $__astroPHP_N) __oob($t389);
__st64($__astroPHP_M, $t389, $t390);
$l1 = $l9;
$l4 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l4;
do {
$l1 = $l1;
$t391 = $l1; if ($t391 < 0 || $t391 + 4 > $__astroPHP_N) __oob($t391);
$l4 = unpack('V', $__astroPHP_M, $t391)[1];
$t392 = ($l4 === 4294967295);
if ($t392) { break 1; }
$t393 = ($l4 === 0);
if ($t393) { break 1; }
$t394 = (($l1 + 4) & 0xFFFFFFFF); if ($t394 < 0 || $t394 + 4 > $__astroPHP_N) __oob($t394);
C84::f84(unpack('V', $__astroPHP_M, $t394)[1], ($l4 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l4 = $l5;
$t395 = $l5;
if ($t395) { continue 1; }
break;
}
$t396 = $l3 + 24; if ($t396 < 0 || $t396 + 4 > $__astroPHP_N) __oob($t396);
$l1 = unpack('V', $__astroPHP_M, $t396)[1];
$t397 = ($l1 === 0);
if ($t397) { break 3; }
C84::f84($l9, ($l1 << (4 & 31)) & 0xFFFFFFFF, 4);
break 3;
} while (false);
$t398 = $l3 + 24; $t399 = $l5; if ($t398 < 0 || $t398 + 4 > $__astroPHP_N) __oob($t398);
$__astroPHP_M[$t398] = chr($t399 & 255); $__astroPHP_M[$t398 + 1] = chr(($t399 >> 8) & 255); $__astroPHP_M[$t398 + 2] = chr(($t399 >> 16) & 255); $__astroPHP_M[$t398 + 3] = chr(($t399 >> 24) & 255);
$l1 = $l2;
$l4 = $l8;
$l5 = $l9;
} while (false);
$l7 = $l4;
do {
$l6 = $l1;
$t400 = $l3 + 24; if ($t400 < 0 || $t400 + 4 > $__astroPHP_N) __oob($t400);
$l1 = $l5;
$t401 = ((($l1) ? $l6 : (unpack('V', $__astroPHP_M, $t400)[1])) === 0);
if ($t401) { break 1; }
do {
$t402 = (($l1) ? (($l6 & 1) ? (($l3 + 24) & 0xFFFFFFFF) : 4) : $l6); if ($t402 < 0 || $t402 + 4 > $__astroPHP_N) __oob($t402);
$l1 = unpack('V', $__astroPHP_M, $t402)[1];
$t403 = ($l1 === 0);
if ($t403) { break 1; }
$l4 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l4;
$l5 = __divu($l1, 10);
$l2 = ($l1 - (__mul32($l5, 10))) & 0xFFFFFFFF;
do {
$t404 = $l3 + 20; if ($t404 < 0 || $t404 + 4 > $__astroPHP_N) __oob($t404);
$l4 = unpack('V', $__astroPHP_M, $t404)[1];
$t405 = $l3 + 12; if ($t405 < 0 || $t405 + 4 > $__astroPHP_N) __oob($t405);
$t406 = ($l4 !== (unpack('V', $__astroPHP_M, $t405)[1]));
if ($t406) { break 1; }
C1856::f1856(($l3 + 12) & 0xFFFFFFFF);
} while (false);
$t407 = $l3 + 16; if ($t407 < 0 || $t407 + 4 > $__astroPHP_N) __oob($t407);
$t408 = (((unpack('V', $__astroPHP_M, $t407)[1]) + $l4) & 0xFFFFFFFF); $t409 = $l2; if ($t408 < 0 || $t408 + 1 > $__astroPHP_N) __oob($t408);
$__astroPHP_M[$t408] = chr($t409 & 255);
$t410 = $l3 + 20; $t411 = ($l4 + 1) & 0xFFFFFFFF; if ($t410 < 0 || $t410 + 4 > $__astroPHP_N) __oob($t410);
$__astroPHP_M[$t410] = chr($t411 & 255); $__astroPHP_M[$t410 + 1] = chr(($t411 >> 8) & 255); $__astroPHP_M[$t410 + 2] = chr(($t411 >> 16) & 255); $__astroPHP_M[$t410 + 3] = chr(($t411 >> 24) & 255);
$l4 = $l5;
$t412 = ($l1 >= 10);
if ($t412) { continue 1; }
break;
}
} while (false);
do {
$t413 = ((($l7 + 4294967295) & 0xFFFFFFFF) > 4294967293);
if ($t413) { break 1; }
C84::f84($l6, ($l7 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t414 = $l3 + 20; if ($t414 < 0 || $t414 + 4 > $__astroPHP_N) __oob($t414);
$t415 = $l0 + 8; $t416 = unpack('V', $__astroPHP_M, $t414)[1]; if ($t415 < 0 || $t415 + 4 > $__astroPHP_N) __oob($t415);
$__astroPHP_M[$t415] = chr($t416 & 255); $__astroPHP_M[$t415 + 1] = chr(($t416 >> 8) & 255); $__astroPHP_M[$t415 + 2] = chr(($t416 >> 16) & 255); $__astroPHP_M[$t415 + 3] = chr(($t416 >> 24) & 255);
$t417 = $l3 + 12; if ($t417 < 0 || $t417 + 8 > $__astroPHP_N) __oob($t417);
$t418 = $l0; $t419 = unpack('P', $__astroPHP_M, $t417)[1]; if ($t418 < 0 || $t418 + 8 > $__astroPHP_N) __oob($t418);
__st64($__astroPHP_M, $t418, $t419);
break 2;
} while (false);
C1881::f1881(0, 0, 1106172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
