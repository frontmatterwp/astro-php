<?php
namespace AstroPHP\Internal\Generated;
final class C94 {
public static function f94($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l5 + 402; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$l6 = (ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8));
$t2 = ($l6 < 11);
if ($t2) { break 1; }
$l7 = ($l4 + 64) & 0xFFFFFFFF;
$l8 = ($l4 + 68) & 0xFFFFFFFF;
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l9 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l9 >= 5);
if ($t4) { break 2; }
$l6 = 4;
$l7 = $l7;
$l8 = $l8;
$l10 = $l9;
break 3;
} while (false);
$l10 = ($l5 + 268) & 0xFFFFFFFF;
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l9 = unpack('V', $__astroPHP_M, $t5)[1];
$l7 = ($l10 + (__mul32($l9, 12))) & 0xFFFFFFFF;
do {
do {
$l8 = ($l9 + 1) & 0xFFFFFFFF;
$t6 = ($l8 > $l6);
if ($t6) { break 1; }
do {
$l11 = ($l6 - $l9) & 0xFFFFFFFF;
$l12 = __mul32($l11, 12);
$t7 = ($l12 === 0);
if ($t7) { break 1; }
__copy($__astroPHP_M, ($l10 + (__mul32($l8, 12))) & 0xFFFFFFFF, $l7, $l12);
} while (false);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l7 + 8; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l7; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$l2 = __mul32($l11, 24);
$t14 = ($l2 === 0);
if ($t14) { break 2; }
__copy($__astroPHP_M, ($l5 + (__mul32($l8, 24))) & 0xFFFFFFFF, ($l5 + (__mul32($l9, 24))) & 0xFFFFFFFF, $l2);
break 2;
} while (false);
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l7 + 8; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l7; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
} while (false);
$l2 = ($l5 + (__mul32($l9, 24))) & 0xFFFFFFFF;
$t21 = $l3 + 16; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 16; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l0 + 64; $t25 = $l9; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 56; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = 4294967295; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l0 + 60; $t32 = unpack('V', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 8; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l2 + 8; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l3; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l2; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l5 + 402; $t40 = ($l6 + 1) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 2 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255);
break 3;
} while (false);
$l11 = ($l4 + 72) & 0xFFFFFFFF;
$l12 = ($l4 + 76) & 0xFFFFFFFF;
$l6 = $l9;
$l7 = $l7;
$l8 = $l8;
$l10 = $l9;
do {
do {
$t41 = ($l9 + 4294967291) & 0xFFFFFFFF;
if ($t41 === 0) { break 3; } elseif ($t41 === 1) { break 2; } else { break 1; }
} while (false);
$l6 = 6;
$l7 = $l11;
$l8 = $l12;
$l10 = ($l9 + 4294967289) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = 5;
$l7 = $l11;
$l8 = $l12;
$l10 = 0;
} while (false);
$t42 = $l4 + 20; $t43 = $l6; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4 + 12; $t45 = $l5; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l4 + 16; $t48 = unpack('V', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C95::f95(($l4 + 24) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
$t49 = $l7; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l1 = unpack('V', $__astroPHP_M, $t49)[1];
$l11 = ($l1 + 268) & 0xFFFFFFFF;
$l5 = $l10;
$l9 = ($l11 + (__mul32($l5, 12))) & 0xFFFFFFFF;
$t50 = $l8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l7 = unpack('V', $__astroPHP_M, $t50)[1];
do {
do {
$l8 = ($l5 + 1) & 0xFFFFFFFF;
$t51 = $l1 + 402; if ($t51 < 0 || $t51 + 2 > $__astroPHP_N) __oob($t51);
$l6 = (ord($__astroPHP_M[$t51]) | (ord($__astroPHP_M[$t51 + 1]) << 8));
$t52 = ($l8 > $l6);
if ($t52) { break 1; }
do {
$l10 = ($l6 - $l5) & 0xFFFFFFFF;
$l12 = __mul32($l10, 12);
$t53 = ($l12 === 0);
if ($t53) { break 1; }
__copy($__astroPHP_M, ($l11 + (__mul32($l8, 12))) & 0xFFFFFFFF, $l9, $l12);
} while (false);
$t54 = $l2 + 8; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l9 + 8; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l2; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l9; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$l2 = __mul32($l10, 24);
$t60 = ($l2 === 0);
if ($t60) { break 2; }
__copy($__astroPHP_M, ($l1 + (__mul32($l8, 24))) & 0xFFFFFFFF, ($l1 + (__mul32($l5, 24))) & 0xFFFFFFFF, $l2);
break 2;
} while (false);
$t61 = $l2 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l9 + 8; $t63 = unpack('V', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$t65 = $l9; $t66 = unpack('P', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
} while (false);
$l2 = ($l1 + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t67 = $l3 + 16; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l2 + 16; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l4 + 24; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$t71 = $l0; $t72 = unpack('P', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l4 + 32; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l0 + 8; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l4 + 40; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l0 + 16; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l4 + 48; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
$t80 = $l0 + 24; $t81 = unpack('P', $__astroPHP_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
$t82 = $l4 + 56; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$t83 = $l0 + 32; $t84 = unpack('P', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l4 + 64; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$t86 = $l0 + 40; $t87 = unpack('P', $__astroPHP_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
$t88 = $l4 + 72; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$t89 = $l0 + 48; $t90 = unpack('P', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$t91 = $l3 + 8; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$t92 = $l2 + 8; $t93 = unpack('P', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
__st64($__astroPHP_M, $t92, $t93);
$t94 = $l3; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
$t95 = $l2; $t96 = unpack('P', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$t97 = $l1 + 402; $t98 = ($l6 + 1) & 0xFFFFFFFF; if ($t97 < 0 || $t97 + 2 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255);
$t99 = $l0 + 64; $t100 = $l5; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0 + 60; $t102 = $l7; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l0 + 56; $t104 = $l1; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
