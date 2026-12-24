<?php
namespace AstroPHP\Internal\Generated;
final class C1137 {
public static function f1137($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ($l3 !== (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t4 = $l1 + 8; $t5 = ($l3 + 1) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = (((unpack('V', $__astroPHP_M, $t6)[1]) + $l3) & 0xFFFFFFFF); $t8 = 123; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
} while (false);
$t9 = $l2 + 20; $t10 = 0; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$t11 = $l2 + 16; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
C1146::f1146(($l2 + 16) & 0xFFFFFFFF, 1110986, 4, 1116172);
$l3 = ($l0 + 68) & 0xFFFFFFFF;
$t13 = $l2 + 28; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l1 = ($l0 + 52) & 0xFFFFFFFF;
$t15 = $l2 + 24; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C1360::f1360(($l2 + 16) & 0xFFFFFFFF, 1111176, 4, ($l2 + 24) & 0xFFFFFFFF);
$t17 = $l0 + 92; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 24; $t19 = (unpack('V', $__astroPHP_M, $t17)[1]) >> (8 & 31); if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
C1541::f1541(($l2 + 16) & 0xFFFFFFFF, 1116180, 10, ($l2 + 24) & 0xFFFFFFFF);
C1542::f1542(($l2 + 16) & 0xFFFFFFFF, 1116190, 8, ($l0 + 32) & 0xFFFFFFFF);
do {
do {
$t20 = $l0 + 56; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ((unpack('V', $__astroPHP_M, $t20)[1]) === 0);
if ($t21) { break 1; }
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = (unpack('V', $__astroPHP_M, $t22)[1]); if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
break 2;
} while (false);
do {
do {
do {
do {
do {
$t24 = $l0 + 72; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) === 0);
if ($t25) { break 1; }
$t26 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
C1504::f1504(($l2 + 8) & 0xFFFFFFFF, $l3);
$t27 = $l2 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l4 = unpack('V', $__astroPHP_M, $t27)[1];
$l1 = $l4;
$t28 = $l3; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ((ord($__astroPHP_M[$t28])) + 4294967230) & 0xFFFFFFFF;
if ($t29 === 0) { break 2; } elseif ($t29 === 1) { break 3; } else { break 6; }
} while (false);
$t30 = $l0 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l1 = unpack('V', $__astroPHP_M, $t30)[1];
break 5;
} while (false);
$t31 = $l3 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l1 + 8; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = ((ord($__astroPHP_M[$t32])) === 65);
if ($t33) { break 2; }
$l1 = $l4;
break 4;
} while (false);
$t34 = $l3 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l1 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l1 + 8; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = ((ord($__astroPHP_M[$t35])) === 34);
if ($t36) { break 2; }
$l1 = $l4;
break 3;
} while (false);
do {
$t37 = $l1 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1 + 12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = unpack('V', $__astroPHP_M, $t38)[1];
if ($t39) { break 1; }
$l1 = $l4;
break 3;
} while (false);
$t40 = $l1 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = (unpack('V', $__astroPHP_M, $t40)[1]); if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = unpack('V', $__astroPHP_M, $t41)[1];
$l1 = (($l4 < $l1)) ? $l4 : $l1;
break 2;
} while (false);
do {
$t42 = $l1 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l1 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = unpack('V', $__astroPHP_M, $t43)[1];
if ($t44) { break 1; }
$l1 = $l4;
break 2;
} while (false);
$t45 = $l1 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (unpack('V', $__astroPHP_M, $t45)[1]); if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l1 = unpack('V', $__astroPHP_M, $t46)[1];
$l1 = (($l4 < $l1)) ? $l4 : $l1;
} while (false);
$t47 = $l0 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l2 + 28; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 24; $t51 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
C1143::f1143(($l2 + 16) & 0xFFFFFFFF, 1116211, 5, ($l2 + 24) & 0xFFFFFFFF);
C1143::f1143(($l2 + 16) & 0xFFFFFFFF, 1116216, 3, ($l2 + 28) & 0xFFFFFFFF);
do {
$t52 = $l2 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = (unpack('V', $__astroPHP_M, $t52)[1]) + 52; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = ((ord($__astroPHP_M[$t53])) !== 1);
if ($t54) { break 1; }
C1144::f1144(($l2 + 16) & 0xFFFFFFFF, 1116219, 5, ($l2 + 24) & 0xFFFFFFFF);
} while (false);
do {
do {
$t55 = $l2 + 16; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l0 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l0 + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l1 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l0; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ($l1 !== (unpack('V', $__astroPHP_M, $t57)[1]));
if ($t58) { break 1; }
C1804::f1804($l0, 125);
break 2;
} while (false);
$t59 = $l0 + 8; $t60 = ($l1 + 1) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 4; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = (((unpack('V', $__astroPHP_M, $t61)[1]) + $l1) & 0xFFFFFFFF); $t63 = 125; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
