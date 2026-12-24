<?php
namespace AstroPHP\Internal\Generated;
final class C1068 {
public static function f1068($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
do {
$t8 = $l1 + 30; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) === 0);
if ($t9) { break 1; }
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) !== 64);
if ($t11) { break 1; }
$t12 = $l1 + 16; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = (((ord($__astroPHP_M[$t12])) & 255) !== 7);
if ($t13) { break 1; }
do {
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l3 === 0);
if ($t16) { break 1; }
do {
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ($l3 < (unpack('V', $__astroPHP_M, $t18)[1]));
if ($t19) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t20 = $l0 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l2; $t22 = ((unpack('V', $__astroPHP_M, $t20)[1]) + $l3) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
do {
$t23 = $l2 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l3 === 0);
if ($t24) { break 1; }
do {
$t25 = $l0 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t25)[1])) & 0xFFFFFFFF;
$t26 = $l0 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l3 < (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t28 = $l0 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l2 + 4; $t30 = ((unpack('V', $__astroPHP_M, $t28)[1]) + $l3) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
$t31 = $l1 + 20; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = (unpack('V', $__astroPHP_M, $t32)[1]); if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = (unpack('V', $__astroPHP_M, $t31)[1]); $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
break 2;
} while (false);
C1082::f1082($l0, ($l1 + 8) & 0xFFFFFFFF);
C1029::f1029($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l2 === 0);
if ($t37) { break 1; }
do {
$t38 = $l0 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t38)[1])) & 0xFFFFFFFF;
$t39 = $l0 + 12; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = ($l2 < (unpack('V', $__astroPHP_M, $t39)[1]));
if ($t40) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t41 = $l0 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l1 + 4; $t43 = ((unpack('V', $__astroPHP_M, $t41)[1]) + $l2) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
