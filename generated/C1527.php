<?php
namespace AstroPHP\Internal\Generated;
final class C1527 {
public static function f1527($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 0);
if ($t2) { break 1; }
do {
$t3 = $l5 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l5; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l0 !== (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
C1804::f1804($l5, 44);
break 3;
} while (false);
$t6 = $l5 + 8; $t7 = ($l0 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = (((unpack('V', $__astroPHP_M, $t8)[1]) + $l0) & 0xFFFFFFFF); $t10 = 44; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
break 2;
} while (false);
$t11 = $l0 + 4; $t12 = 1; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
} while (false);
$l0 = ($l2 + 3) & 0xFFFFFFFF;
C1781::f1781($l5, $l0);
$t13 = $l5 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l5 + 8; $t15 = ($l6 + $l0) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l5 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l0 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l4 + 28; $t18 = 2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 24; $t20 = 1116224; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4 + 20; $t22 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 16; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 12; $t26 = 1; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 8; $t28 = 1111095; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4; $t30 = 12884901888; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$l7 = ($l4 + 8) & 0xFFFFFFFF;
$l8 = 0;
$l0 = ($l0 + $l6) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l0;
$l2 = 3;
$l1 = 0;
do {
$l8 = $l8;
$t31 = ($l8 === 3);
if ($t31) { break 1; }
$l2 = ($l8 + 1) & 0xFFFFFFFF;
$l1 = ($l7 + (($l8 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l0 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l1 = unpack('V', $__astroPHP_M, $t33)[1];
} while (false);
$l0 = $l0;
$l2 = $l2;
do {
$l1 = $l1;
$t34 = ($l1 === 0);
if ($t34) { break 1; }
do {
$t35 = ($l0 === 0);
if ($t35) { break 1; }
__copy($__astroPHP_M, $l6, $l1, $l0);
} while (false);
$l8 = $l2;
$l0 = ($l6 + $l0) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$t36 = $l5 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l0 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l0 !== (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
C1804::f1804($l5, 91);
break 2;
} while (false);
$t39 = $l5 + 8; $t40 = ($l0 + 1) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l5 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = (((unpack('V', $__astroPHP_M, $t41)[1]) + $l0) & 0xFFFFFFFF); $t43 = 91; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
} while (false);
do {
$t44 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l7 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = ($l7 === 0);
if ($t46) { break 1; }
$l0 = ($l7) ? 8 : 0;
$l2 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
do {
do {
$t47 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l1 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = ((ord($__astroPHP_M[$t48])) === 255);
if ($t49) { break 1; }
C1178::f1178($l1, $l5);
break 2;
} while (false);
C1798::f1798($l5, 1111269, 4);
} while (false);
$t50 = ($l2 === $l0);
if ($t50) { break 1; }
$l8 = ($l1 + $l2) & 0xFFFFFFFF;
$l2 = (($l2 - $l0) & 0xFFFFFFFF) >> (3 & 31);
$l0 = ($l1 + $l0) & 0xFFFFFFFF;
$l6 = ($l0 + 8) & 0xFFFFFFFF;
$l0 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l0;
$l0 = $l6;
$l6 = $l2;
do {
do {
$t51 = $l5 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l2 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l5; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l2 !== (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
C1804::f1804($l5, 44);
break 2;
} while (false);
$t54 = $l5 + 8; $t55 = ($l2 + 1) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l5 + 4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = (((unpack('V', $__astroPHP_M, $t56)[1]) + $l2) & 0xFFFFFFFF); $t58 = 44; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255);
} while (false);
do {
do {
$t59 = $l1; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = ((ord($__astroPHP_M[$t59])) === 255);
if ($t60) { break 1; }
C1178::f1178($l1, $l5);
break 2;
} while (false);
C1798::f1798($l5, 1111269, 4);
} while (false);
$l1 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l2 = $l1;
$l6 = ($l0 + ((($l0 === $l8)) ? 0 : 8)) & 0xFFFFFFFF;
$l0 = $l0;
$t61 = $l1;
if ($t61) { continue 1; }
break;
}
} while (false);
do {
$t62 = $l3 + 4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l0 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l0; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ((unpack('V', $__astroPHP_M, $t63)[1]) === 0);
if ($t64) { break 1; }
do {
$t65 = ($l7 === 0);
if ($t65) { break 1; }
do {
$t66 = $l5 + 8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l2 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l5; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ($l2 !== (unpack('V', $__astroPHP_M, $t67)[1]));
if ($t68) { break 1; }
C1804::f1804($l5, 44);
break 2;
} while (false);
$t69 = $l5 + 8; $t70 = ($l2 + 1) & 0xFFFFFFFF; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l5 + 4; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = (((unpack('V', $__astroPHP_M, $t71)[1]) + $l2) & 0xFFFFFFFF); $t73 = 44; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
} while (false);
$t74 = $l0; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
C1152::f1152(unpack('V', $__astroPHP_M, $t74)[1], $l5);
} while (false);
do {
do {
$t75 = $l5 + 8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l0 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l5; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = ($l0 !== (unpack('V', $__astroPHP_M, $t76)[1]));
if ($t77) { break 1; }
C1804::f1804($l5, 93);
break 2;
} while (false);
$t78 = $l5 + 8; $t79 = ($l0 + 1) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l5 + 4; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = (((unpack('V', $__astroPHP_M, $t80)[1]) + $l0) & 0xFFFFFFFF); $t82 = 93; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
