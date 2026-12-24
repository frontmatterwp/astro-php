<?php
namespace AstroPHP\Internal\Generated;
final class C1120 {
public static function f1120($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 1; }
do {
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF;
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l2 < (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t7 = $l0 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 4; $t9 = ((unpack('V', $__astroPHP_M, $t7)[1]) + $l2) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 3; }
do {
$t12 = $l0 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l2 < (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
C1028::f1028($l0, ($l1 + 8) & 0xFFFFFFFF);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 8; $t17 = ((unpack('V', $__astroPHP_M, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
return;
} while (false);
do {
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l2 === 0);
if ($t19) { break 1; }
do {
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF;
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l2 < (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t23 = $l0 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 4; $t25 = ((unpack('V', $__astroPHP_M, $t23)[1]) + $l2) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
$t26 = $l1 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l2 === 0);
if ($t27) { break 2; }
do {
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t28)[1])) & 0xFFFFFFFF;
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l2 < (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
C1028::f1028($l0, ($l1 + 8) & 0xFFFFFFFF);
return;
} while (false);
$t31 = $l0 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 8; $t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) + $l2) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
return;
} while (false);
do {
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l2 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l2 === 0);
if ($t35) { break 1; }
do {
$t36 = $l0 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t36)[1])) & 0xFFFFFFFF;
$t37 = $l0 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l2 < (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t39 = $l0 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l1 + 4; $t41 = ((unpack('V', $__astroPHP_M, $t39)[1]) + $l2) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
} while (false);
$t42 = $l1 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l2 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l2 === 0);
if ($t43) { break 1; }
do {
$t44 = $l0 + 8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t44)[1])) & 0xFFFFFFFF;
$t45 = $l0 + 12; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ($l2 < (unpack('V', $__astroPHP_M, $t45)[1]));
if ($t46) { break 1; }
C1028::f1028($l0, ($l1 + 8) & 0xFFFFFFFF);
return;
} while (false);
$t47 = $l0 + 16; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 8; $t49 = ((unpack('V', $__astroPHP_M, $t47)[1]) + $l2) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
