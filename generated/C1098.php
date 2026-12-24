<?php
namespace AstroPHP\Internal\Generated;
final class C1098 {
public static function f1098($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 34);
if ($t1) { break 1; }
$l2 = ($l1 + 8) & 0xFFFFFFFF;
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 1; }
do {
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF;
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l3 < (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t7 = $l0 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1; $t9 = ((unpack('V', $__astroPHP_M, $t7)[1]) + $l3) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
do {
$t10 = $l2; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) === 31);
if ($t11) { break 1; }
C1059::f1059($l0, $l2);
} while (false);
do {
$t12 = $l1 + 20; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$l2 = __mul32($l2, 88);
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1108::f1108($l0, $l3);
$l4 = ($l2 + 4294967208) & 0xFFFFFFFF;
$l2 = $l4;
$l3 = ($l3 + 88) & 0xFFFFFFFF;
$t15 = $l4;
if ($t15) { continue 1; }
break;
}
} while (false);
do {
$t16 = $l1 + 60; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) === 2);
if ($t17) { break 1; }
do {
$t18 = $l1 + 32; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l2 === 0);
if ($t19) { break 1; }
do {
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF;
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l2 < (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C1028::f1028($l0, ($l1 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
$t23 = $l0 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 32; $t25 = ((unpack('V', $__astroPHP_M, $t23)[1]) + $l2) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
$t26 = $l1 + 36; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l2 === 0);
if ($t27) { break 1; }
do {
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t28)[1])) & 0xFFFFFFFF;
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l2 < (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
C1028::f1028($l0, ($l1 + 36) & 0xFFFFFFFF);
break 2;
} while (false);
$t31 = $l0 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 36; $t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) + $l2) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
do {
$t34 = $l1 + 64; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l2 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l2 === 0);
if ($t35) { break 1; }
C1109::f1109($l0, $l2);
} while (false);
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l2 === 0);
if ($t37) { break 2; }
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
return;
} while (false);
$t44 = $l1 + 12; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
C1107::f1107($l0, unpack('V', $__astroPHP_M, $t44)[1], $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
