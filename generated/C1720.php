<?php
namespace AstroPHP\Internal\Generated;
final class C1720 {
public static function f1720($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l5 = (int)(($l3 >= $l4));
$t3 = $l5;
if ($t3) { break 1; }
do {
do {
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$t5 = (((unpack('V', $__astroPHP_M, $t4)[1]) + $l6) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) === 10);
if ($t6) { break 1; }
do {
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (((unpack('V', $__astroPHP_M, $t7)[1]) + $l6) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) !== 13);
if ($t9) { break 1; }
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t10 = ($l6 >= $l4);
if ($t10) { break 3; }
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = (((unpack('V', $__astroPHP_M, $t11)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) !== 10);
if ($t13) { break 3; }
} while (false);
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l6 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$t15 = (((unpack('V', $__astroPHP_M, $t14)[1]) + $l6) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t15)[1]) !== 8232);
if ($t16) { break 3; }
$l5 = 1;
do {
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (((unpack('V', $__astroPHP_M, $t17)[1]) + $l6) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l4 < 128);
if ($t19) { break 1; }
$l5 = 2;
$t20 = ($l4 < 2048);
if ($t20) { break 1; }
$l5 = (($l4 < 65536)) ? 3 : 4;
} while (false);
$t21 = $l1 + 20; $t22 = ($l3 + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 24; $t24 = ($l5 + $l2) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l5 = 8232;
$l4 = 1;
break 4;
} while (false);
$l5 = 1;
do {
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = (((unpack('V', $__astroPHP_M, $t25)[1]) + $l6) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l4 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l4 < 128);
if ($t27) { break 1; }
$l5 = 2;
$t28 = ($l4 < 2048);
if ($t28) { break 1; }
$l5 = (($l4 < 65536)) ? 3 : 4;
} while (false);
$t29 = $l1 + 20; $t30 = ($l3 + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 24; $t32 = ($l5 + $l2) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$l5 = 10;
$l4 = 1;
break 3;
} while (false);
$l5 = 1;
do {
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = (((unpack('V', $__astroPHP_M, $t33)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l3 < 128);
if ($t35) { break 1; }
$l5 = 2;
$t36 = ($l3 < 2048);
if ($t36) { break 1; }
$l5 = (($l3 < 65536)) ? 3 : 4;
} while (false);
$t37 = $l1 + 20; $t38 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 24; $t40 = ($l5 + $l2) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l5 = 13;
$l4 = 1;
break 2;
} while (false);
do {
do {
do {
do {
$t41 = $l5;
if ($t41) { break 1; }
$t42 = $l1 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l5 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$t43 = (((unpack('V', $__astroPHP_M, $t42)[1]) + $l5) & 0xFFFFFFFF); if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ((unpack('V', $__astroPHP_M, $t43)[1]) === 8233);
if ($t44) { break 2; }
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (((unpack('V', $__astroPHP_M, $t45)[1]) + $l5) & 0xFFFFFFFF); if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = ((unpack('V', $__astroPHP_M, $t46)[1]) === 13);
if ($t47) { break 3; }
break 4;
} while (false);
$l4 = 0;
break 4;
} while (false);
$l4 = 1;
do {
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = (((unpack('V', $__astroPHP_M, $t48)[1]) + $l5) & 0xFFFFFFFF); if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l5 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l5 < 128);
if ($t50) { break 1; }
$l4 = 2;
$t51 = ($l5 < 2048);
if ($t51) { break 1; }
$l4 = (($l5 < 65536)) ? 3 : 4;
} while (false);
$t52 = $l1 + 20; $t53 = ($l3 + 1) & 0xFFFFFFFF; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 24; $t55 = ($l4 + $l2) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l5 = 8233;
$l4 = 1;
break 3;
} while (false);
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = (int)(($l6 >= $l4));
$t56 = $l7;
if ($t56) { break 1; }
$l4 = 0;
$t57 = $l1 + 4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = (((unpack('V', $__astroPHP_M, $t57)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = ((unpack('V', $__astroPHP_M, $t58)[1]) !== 10);
if ($t59) { break 2; }
$l5 = 1;
do {
$t60 = $l1 + 4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = (((unpack('V', $__astroPHP_M, $t60)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l4 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = ($l4 < 128);
if ($t62) { break 1; }
$l5 = 2;
$t63 = ($l4 < 2048);
if ($t63) { break 1; }
$l5 = (($l4 < 65536)) ? 3 : 4;
} while (false);
$t64 = $l1 + 20; $t65 = $l6; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 24; $t67 = ($l5 + $l2) & 0xFFFFFFFF; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
do {
$t68 = ($l7 === 0);
if ($t68) { break 1; }
$l5 = 10;
$l4 = 1;
break 3;
} while (false);
$l5 = 1;
do {
$t69 = $l1 + 4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = (((unpack('V', $__astroPHP_M, $t69)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l4 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = ($l4 < 128);
if ($t71) { break 1; }
$l5 = 2;
$t72 = ($l4 < 2048);
if ($t72) { break 1; }
$l5 = (($l4 < 65536)) ? 3 : 4;
} while (false);
$t73 = $l1 + 20; $t74 = ($l3 + 2) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l1 + 24; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = $l1 + 24; $t77 = ((unpack('V', $__astroPHP_M, $t75)[1]) + $l5) & 0xFFFFFFFF; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$l5 = 10;
$l4 = 1;
break 2;
} while (false);
$l4 = 0;
} while (false);
$t78 = $l0 + 4; $t79 = $l5; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0; $t81 = $l4; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
