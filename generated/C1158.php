<?php
namespace AstroPHP\Internal\Generated;
final class C1158 {
public static function f1158($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t3 = $l1 + 8; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (((unpack('V', $__astroPHP_M, $t5)[1]) + $l3) & 0xFFFFFFFF); $t7 = 123; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
} while (false);
$t8 = $l2 + 12; $t9 = 0; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$t10 = $l2 + 8; $t11 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l3 = ($l0 + 16) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t12 = $l0 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ord($__astroPHP_M[$t13]);
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 3; } elseif ($t14 === 3) { break 4; } else { break 1; }
} while (false);
C1146::f1146(($l2 + 8) & 0xFFFFFFFF, 1110986, 4, 1111108);
do {
$t15 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t15)[1]) === 0);
if ($t16) { break 1; }
C1543::f1543(($l2 + 8) & 0xFFFFFFFF, 1111116, 10, $l3);
} while (false);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (unpack('V', $__astroPHP_M, $t17)[1]) + 8; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 16; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
C1146::f1146(($l2 + 8) & 0xFFFFFFFF, 1111048, 4, ($l2 + 16) & 0xFFFFFFFF);
break 4;
} while (false);
C1146::f1146(($l2 + 8) & 0xFFFFFFFF, 1110986, 4, 1112564);
do {
$t21 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) === 0);
if ($t22) { break 1; }
C1543::f1543(($l2 + 8) & 0xFFFFFFFF, 1111116, 10, $l3);
} while (false);
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l2 + 20; $t25 = ($l3 + 24) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 16; $t27 = ($l3 + 8) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C1349::f1349(($l2 + 8) & 0xFFFFFFFF, 1112572, 10, ($l2 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
C1146::f1146(($l2 + 8) & 0xFFFFFFFF, 1110986, 4, 1112624);
do {
$t28 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ((unpack('V', $__astroPHP_M, $t28)[1]) === 0);
if ($t29) { break 1; }
C1543::f1543(($l2 + 8) & 0xFFFFFFFF, 1111116, 10, $l3);
} while (false);
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2 + 20; $t32 = ($l3 + 24) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 16; $t34 = ($l3 + 8) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C1352::f1352(($l2 + 8) & 0xFFFFFFFF, 1112632, 8, ($l2 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
C1146::f1146(($l2 + 8) & 0xFFFFFFFF, 1110986, 4, 1112540);
do {
$t35 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ((unpack('V', $__astroPHP_M, $t35)[1]) === 0);
if ($t36) { break 1; }
C1543::f1543(($l2 + 8) & 0xFFFFFFFF, 1111116, 10, $l3);
} while (false);
$t37 = $l2 + 32; $t38 = 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 36; $t40 = 0; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l2 + 16; $t42 = 0; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 44; $t44 = 0; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l2 + 28; $t47 = ((unpack('V', $__astroPHP_M, $t45)[1]) + 8) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
C1140::f1140(($l2 + 8) & 0xFFFFFFFF, 1111456, 4, ($l2 + 16) & 0xFFFFFFFF);
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
C1233::f1233(($l2 + 8) & 0xFFFFFFFF, 1111460, 5, ((unpack('V', $__astroPHP_M, $t48)[1]) + 16) & 0xFFFFFFFF);
} while (false);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l1 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l3 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l4 = unpack('V', $__astroPHP_M, $t51)[1];
C1142::f1142(($l2 + 8) & 0xFFFFFFFF, 1111126, 8, ($l0 + 28) & 0xFFFFFFFF);
$l1 = ($l0 + 24) & 0xFFFFFFFF;
C1544::f1544(($l2 + 8) & 0xFFFFFFFF, 1111134, 14, $l1);
do {
do {
$t52 = $l0; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ((unpack('V', $__astroPHP_M, $t52)[1]) === 0);
if ($t53) { break 1; }
$t54 = $l0 + 4; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l1 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l0 + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l0 = unpack('V', $__astroPHP_M, $t55)[1];
break 2;
} while (false);
do {
$t56 = $l1; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l0 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l0;
if ($t57) { break 1; }
$l1 = $l3;
$l0 = $l4;
break 2;
} while (false);
$t58 = $l0; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l0 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
C1744::f1744($l2, $l3, $l4, unpack('V', $__astroPHP_M, $t58)[1], unpack('V', $__astroPHP_M, $t59)[1]);
$t60 = $l2; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l1 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = $l2 + 4; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l0 = unpack('V', $__astroPHP_M, $t61)[1];
} while (false);
$t62 = $l2 + 20; $t63 = $l0; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 16; $t65 = $l1; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
C1143::f1143(($l2 + 8) & 0xFFFFFFFF, 1116211, 5, ($l2 + 16) & 0xFFFFFFFF);
C1143::f1143(($l2 + 8) & 0xFFFFFFFF, 1116216, 3, ($l2 + 20) & 0xFFFFFFFF);
do {
$t66 = $l2 + 8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = (unpack('V', $__astroPHP_M, $t66)[1]) + 52; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$t68 = ((ord($__astroPHP_M[$t67])) !== 1);
if ($t68) { break 1; }
C1144::f1144(($l2 + 8) & 0xFFFFFFFF, 1116219, 5, ($l2 + 16) & 0xFFFFFFFF);
} while (false);
do {
do {
$t69 = $l2 + 8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l0 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = $l0 + 8; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l1 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l0; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = ($l1 !== (unpack('V', $__astroPHP_M, $t71)[1]));
if ($t72) { break 1; }
C1804::f1804($l0, 125);
break 2;
} while (false);
$t73 = $l0 + 8; $t74 = ($l1 + 1) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0 + 4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = (((unpack('V', $__astroPHP_M, $t75)[1]) + $l1) & 0xFFFFFFFF); $t77 = 125; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
