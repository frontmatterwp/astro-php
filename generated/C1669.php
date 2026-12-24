<?php
namespace AstroPHP\Internal\Generated;
final class C1669 {
public static function f1669($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 >= $l4);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = ((unpack('V', $__astroPHP_M, $t3)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 91);
if ($t5) { break 1; }
$t6 = $l1 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 24; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t10 = $l1 + 20; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
do {
do {
$t12 = ($l5 < $l4);
if ($t12) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = ((unpack('V', $__astroPHP_M, $t13)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t14 = $l5 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) !== 94);
if ($t15) { break 1; }
$t16 = $l5 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 24; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 20; $t20 = ($l3 + 2) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l4 = 1;
} while (false);
$l5 = $l4;
C1688::f1688(($l2 + 12) & 0xFFFFFFFF, $l1);
$l3 = 255;
do {
$t21 = $l2 + 12; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l4 = ord($__astroPHP_M[$t21]);
$t22 = ($l4 === 255);
if ($t22) { break 1; }
$t23 = $l2 + 28; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l2 + 8; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 20; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l2; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$l3 = $l4;
} while (false);
$t29 = $l2 + 16; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l4 = unpack('V', $__astroPHP_M, $t29)[1];
$l3 = $l3;
$t30 = ($l3 !== 255);
if ($t30) { break 2; }
$t31 = $l0 + 25; $t32 = 255; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$t33 = $l0; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
break 3;
} while (false);
$t35 = $l0 + 25; $t36 = 2; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
break 2;
} while (false);
$t37 = $l2 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l7 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l2 + 40; $t39 = $l7; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l9 = unpack('P', $__astroPHP_M, $t40)[1];
$t41 = $l2 + 32; $t42 = $l9; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l2 + 12; $t44 = $l4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 16; $t46 = $l9; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l2 + 24; $t48 = $l7; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
do {
$t49 = $l1 + 20; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l7 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l1 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ($l7 >= (unpack('V', $__astroPHP_M, $t50)[1]));
if ($t51) { break 1; }
$t52 = $l1 + 4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l8 = ((unpack('V', $__astroPHP_M, $t52)[1]) + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t53 = $l8 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ((unpack('V', $__astroPHP_M, $t53)[1]) !== 93);
if ($t54) { break 1; }
$t55 = $l8 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l8 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l1 + 24; $t57 = $l8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 20; $t59 = ($l7 + 1) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = C1698::f1698($l3, ($l2 + 12) & 0xFFFFFFFF);
$l7 = $t60;
$t61 = $l1 + 56; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l1 = unpack('V', $__astroPHP_M, $t61)[1];
$l8 = ($l8 + $l1) & 0xFFFFFFFF;
$l1 = ($l1 + $l6) & 0xFFFFFFFF;
do {
$t62 = $l5 & $l7;
if ($t62) { break 1; }
$t63 = $l2 + 40; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l0 + 20; $t65 = unpack('V', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 32; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l0 + 12; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l0 + 26; $t70 = $l3; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
$t71 = $l0 + 25; $t72 = $l7; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255);
$t73 = $l0 + 24; $t74 = $l5; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255);
$t75 = $l0 + 8; $t76 = $l4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0 + 4; $t78 = $l8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0; $t80 = $l1; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
break 3;
} while (false);
$t81 = C1699::f1699($l1, $l8);
$l1 = $t81;
$t82 = $l0 + 25; $t83 = 255; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$t84 = $l0; $t85 = $l1; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 2;
} while (false);
$t86 = $l1 + 56; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l3 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = $l1 + 24; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = C1656::f1656(($l3 + $l6) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t87)[1])) & 0xFFFFFFFF, 1117034, 15);
$l1 = $t88;
$t89 = $l0 + 25; $t90 = 255; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255);
$t91 = $l0; $t92 = $l1; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
