<?php
namespace AstroPHP\Internal\Generated;
final class C1041 {
public static function f1041($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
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
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
do {
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l2 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
C1028::f1028($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t13 = $l0 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 8; $t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
do {
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l2 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l2 === 0);
if ($t17) { break 1; }
do {
$t18 = $l0 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t18)[1])) & 0xFFFFFFFF;
$t19 = $l0 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l2 < (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
C1028::f1028($l0, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t21 = $l0 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 12; $t23 = ((unpack('V', $__astroPHP_M, $t21)[1]) + $l2) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
do {
$t24 = $l1 + 36; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = ((ord($__astroPHP_M[$t24])) === 255);
if ($t25) { break 1; }
C1031::f1031($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t26 = $l1 + 44; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((ord($__astroPHP_M[$t26])) === 255);
if ($t27) { break 1; }
C1031::f1031($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
do {
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l2 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l2 === 0);
if ($t29) { break 1; }
do {
$t30 = $l0 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t30)[1])) & 0xFFFFFFFF;
$t31 = $l0 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l2 < (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t33 = $l0 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 4; $t35 = ((unpack('V', $__astroPHP_M, $t33)[1]) + $l2) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
