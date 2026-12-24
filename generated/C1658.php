<?php
namespace AstroPHP\Internal\Generated;
final class C1658 {
public static function f1658($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 100);
if ($t5) { break 1; }
$l5 = $l5;
$l3 = $l3;
$l6 = 0;
break 2;
} while (false);
do {
$t6 = $l1 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l3 >= $l4);
if ($t7) { break 1; }
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = ((unpack('V', $__astroPHP_M, $t8)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l5 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ((unpack('V', $__astroPHP_M, $t9)[1]) !== 68);
if ($t10) { break 1; }
$l5 = $l5;
$l3 = $l3;
$l6 = 1;
break 2;
} while (false);
do {
$t11 = $l1 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l3 >= $l4);
if ($t12) { break 1; }
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = ((unpack('V', $__astroPHP_M, $t13)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t14 = $l5 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) !== 115);
if ($t15) { break 1; }
$l5 = $l5;
$l3 = $l3;
$l6 = 2;
break 2;
} while (false);
do {
$t16 = $l1 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l3 >= $l4);
if ($t17) { break 1; }
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = ((unpack('V', $__astroPHP_M, $t18)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t19 = $l5 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ((unpack('V', $__astroPHP_M, $t19)[1]) !== 83);
if ($t20) { break 1; }
$l5 = $l5;
$l3 = $l3;
$l6 = 3;
break 2;
} while (false);
do {
$t21 = $l1 + 20; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l3 >= $l4);
if ($t22) { break 1; }
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l7 = ((unpack('V', $__astroPHP_M, $t23)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = $l7;
$l3 = $l3;
$l6 = 4;
$t24 = $l7 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) === 119);
if ($t25) { break 2; }
} while (false);
do {
$t26 = $l1 + 20; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l3 < $l4);
if ($t27) { break 1; }
$l4 = 255;
break 3;
} while (false);
$l4 = 255;
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l5 = ((unpack('V', $__astroPHP_M, $t28)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t29 = $l5 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ((unpack('V', $__astroPHP_M, $t29)[1]) !== 87);
if ($t30) { break 2; }
$l5 = $l5;
$l3 = $l3;
$l6 = 5;
} while (false);
$t31 = $l5 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l4 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l1 + 24; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 20; $t35 = ($l3 + 1) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 56; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l0 + 4; $t38 = ($l4 + $l1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0; $t40 = ($l1 + $l2) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l4 = $l6;
} while (false);
$t41 = $l0 + 8; $t42 = $l4; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
