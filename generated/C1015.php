<?php
namespace AstroPHP\Internal\Generated;
final class C1015 {
public static function f1015($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
$t0 = ($l4 < 65);
if ($t0) { break 1; }
do {
do {
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l6 === 4294967295);
if ($t2) { break 1; }
$t3 = $l3 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
$l7 = ($l7) ? (((((unpack('V', $__astroPHP_M, $t3)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF) : 0;
break 2;
} while (false);
$t5 = $l3 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = (unpack('V', $__astroPHP_M, $t5)[1]) ? (($l3 + 8) & 0xFFFFFFFF) : 0;
} while (false);
do {
do {
$l7 = $l7;
$t6 = $l7;
if ($t6) { break 1; }
$l9 = 0;
break 2;
} while (false);
$t7 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = (__clz32((unpack('V', $__astroPHP_M, $t7)[1])));
do {
do {
$t8 = ($l6 === 4294967295);
if ($t8) { break 1; }
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
break 2;
} while (false);
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
} while (false);
$l9 = __sub64($l9, ($l7 << (5 & 63)));
} while (false);
$l10 = $l9;
$l9 = __add64($l10, ($l4 << (5 & 63)));
$t11 = (((int)(($l9 === 0))) === 0);
if ($t11) { break 2; }
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l5 + 72; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l5 + 64; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l3 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l5 + 88; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l5 + 80; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
C1017::f1017($l0, ($l5 + 64) & 0xFFFFFFFF, $l2, ($l5 + 80) & 0xFFFFFFFF, $l4);
break 3;
} while (false);
C1016::f1016(($l5 + 64) & 0xFFFFFFFF, $l1, $l2, $l4);
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l5 + 88; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l5 + 80; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
C981::f981($l0, ($l5 + 64) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF);
$t30 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l3 === 4294967295);
if ($t31) { break 2; }
$t32 = ($l3 === 0);
if ($t32) { break 2; }
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
C84::f84(unpack('V', $__astroPHP_M, $t33)[1], ($l3 << (2 & 31)) & 0xFFFFFFFF, 4);
break 2;
} while (false);
C978::f978(($l5 + 4) & 0xFFFFFFFF, $l3, $l9);
C1016::f1016(($l5 + 80) & 0xFFFFFFFF, $l1, $l2, $l4);
C978::f978(($l5 + 64) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF, $l9);
C1014::f1014(($l5 + 16) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF, $l4);
$t34 = $l5 + 36; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l5 + 72; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l5 + 28; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l5 + 64; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
C1017::f1017(($l5 + 40) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF, ($l5 + 4) & 0xFFFFFFFF, $l4);
do {
do {
$t40 = $l5 + 56; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
$l4 = ($l5 + 52) & 0xFFFFFFFF;
$t41 = $l5 + 52; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l7 = unpack('V', $__astroPHP_M, $t41)[1];
$l2 = (int)(($l7 === 4294967294));
$t42 = (($l2) ? $l3 : $l4); if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ((unpack('V', $__astroPHP_M, $t42)[1]) === 4294967295);
if ($t43) { break 1; }
$t44 = (($l2) ? (($l3 + 8) & 0xFFFFFFFF) : (($l5 + 60) & 0xFFFFFFFF)); if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l2 = (int)(((unpack('V', $__astroPHP_M, $t44)[1]) === 0));
break 2;
} while (false);
$t45 = (($l2) ? (($l3 + 4) & 0xFFFFFFFF) : (($l5 + 56) & 0xFFFFFFFF)); if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l2 = (unpack('V', $__astroPHP_M, $t45)[1]) ^ 1;
} while (false);
do {
do {
$t46 = $l2;
if ($t46) { break 1; }
C1008::f1008(($l5 + 80) & 0xFFFFFFFF, $l4, (__ltu64($l9, 137438953472)) ? (((__shru64($l9, 5)) & 0xFFFFFFFF)) : 4294967295, (($l10 & 0xFFFFFFFF)) & 31);
break 2;
} while (false);
do {
$t47 = ($l7 === 4294967294);
if ($t47) { break 1; }
$t48 = $l4 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l5 + 88; $t50 = unpack('V', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l4; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l5 + 80; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
break 2;
} while (false);
$t54 = $l3 + 8; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l4 = unpack('V', $__astroPHP_M, $t54)[1];
do {
do {
do {
do {
do {
do {
$t55 = $l3; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = ((unpack('V', $__astroPHP_M, $t55)[1]) === 4294967295);
if ($t56) { break 1; }
$t57 = $l3 + 4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l6 = unpack('V', $__astroPHP_M, $t57)[1];
$l3 = $l4;
$l7 = 4294967295;
do {
do {
$t58 = $l4;
if ($t58 === 0) { break 8; } elseif ($t58 === 1) { break 1; } else { break 2; }
} while (false);
$t59 = $l6; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l2 = unpack('V', $__astroPHP_M, $t59)[1];
$l3 = 1;
break 3;
} while (false);
do {
do {
do {
$t60 = $l4;
if ($t60) { break 1; }
$l3 = 4;
$l2 = 0;
break 2;
} while (false);
C87::f87();
do {
$l2 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t61 = C83::f83($l2, 4);
$l3 = $t61;
$t62 = $l3;
if ($t62) { break 1; }
$l3 = $l2;
$l2 = 4;
$l7 = 1;
break 3;
} while (false);
$l3 = $l3;
$l2 = $l4;
} while (false);
$l7 = 0;
} while (false);
$l8 = $l2;
$l3 = $l3;
$t63 = $l7;
if ($t63) { break 3; }
do {
$t64 = $l4;
if ($t64) { break 1; }
$l2 = 0;
break 6;
} while (false);
$l2 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t65 = ($l2 === 0);
if ($t65) { break 4; }
__copy($__astroPHP_M, $l3, $l6, $l2);
break 4;
} while (false);
$l2 = $l4;
$t66 = $l3 + 4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l3 = unpack('V', $__astroPHP_M, $t66)[1];
} while (false);
$l7 = 4294967295;
break 4;
} while (false);
C1851::f1851($l8, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l4;
} while (false);
$l3 = $l3;
$l7 = $l8;
} while (false);
$t67 = $l5 + 88; $t68 = $l2; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l5 + 84; $t70 = $l3; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l5 + 80; $t72 = $l7; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
} while (false);
$t73 = $l5 + 48; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l0 + 8; $t75 = unpack('V', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l5 + 40; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l0; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l5 + 80; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
$t80 = $l0 + 12; $t81 = unpack('P', $__astroPHP_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
$t82 = $l5 + 88; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l0 + 20; $t84 = unpack('V', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l1; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l3 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = ($l3 === 4294967295);
if ($t86) { break 1; }
$t87 = ($l3 === 0);
if ($t87) { break 1; }
$t88 = $l1 + 4; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
C84::f84(unpack('V', $__astroPHP_M, $t88)[1], ($l3 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
