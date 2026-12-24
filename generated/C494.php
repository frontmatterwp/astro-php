<?php
namespace AstroPHP\Internal\Generated;
final class C494 {
public static function f494($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 71; $t2 = 0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
C509::f509(($l2 + 56) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 56; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 60; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
C510::f510(($l2 + 48) & 0xFFFFFFFF, $l1, $l3, ord($__astroPHP_M[$t3]), unpack('V', $__astroPHP_M, $t4)[1], ($l2 + 71) & 0xFFFFFFFF, 1);
$t5 = $l2 + 48; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = $l2 + 52; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
C556::f556(($l2 + 40) & 0xFFFFFFFF, $l1, $l3, ord($__astroPHP_M[$t5]), unpack('V', $__astroPHP_M, $t6)[1], ($l2 + 71) & 0xFFFFFFFF);
$t7 = $l2 + 44; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 76; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 40; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l5 = ord($__astroPHP_M[$t10]);
$t11 = $l2 + 72; $t12 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
do {
do {
$t13 = $l2 + 71; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 1);
if ($t14) { break 1; }
$l1 = $l5;
$l3 = $l4;
break 2;
} while (false);
do {
$t15 = $l1 + 553; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = (((ord($__astroPHP_M[$t15])) & 16) === 0);
if ($t16) { break 1; }
C1504::f1504(($l2 + 32) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$t17 = $l2 + 32; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 36; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = C578::f578(unpack('V', $__astroPHP_M, $t17)[1], unpack('V', $__astroPHP_M, $t18)[1]);
$l6 = $t19;
do {
$t20 = $l1 + 328; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l1 + 320; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l7 !== (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t23 = $l1 + 324; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = (((unpack('V', $__astroPHP_M, $t23)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t25 = $l6; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 328; $t27 = ($l7 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$l7 = $l4;
do {
$t28 = (($l5 & 255) !== 38);
if ($t28) { break 1; }
C1504::f1504(($l2 + 16) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$t29 = $l2 + 20; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l3 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l2 + 16; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l5 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l1 + 544; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
C1621::f1621(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t31)[1]);
$t32 = $l7 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l6 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l2 + 8; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$l8 = ord($__astroPHP_M[$t33]);
$t34 = $l2 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l7 + 12; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l7 + 8; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l9 = ord($__astroPHP_M[$t37]);
$t38 = $l7 + 8; $t39 = $l8; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
C534::f534($l2, $l1, $l5, $l3, $l9, $l6);
$t40 = $l2; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l1 = ord($__astroPHP_M[$t40]);
$t41 = $l2 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l7 + 12; $t43 = unpack('V', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l7 + 8; $t45 = $l1; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$l1 = 38;
$l3 = $l4;
break 2;
} while (false);
$t46 = $l1 + 548; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
C534::f534(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, unpack('V', $__astroPHP_M, $t46)[1], $l5, $l7);
$t47 = $l2 + 24; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l1 = ord($__astroPHP_M[$t47]);
$t48 = $l2 + 28; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l3 = unpack('V', $__astroPHP_M, $t48)[1];
} while (false);
$t49 = $l0 + 4; $t50 = $l3; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0; $t52 = $l1; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
