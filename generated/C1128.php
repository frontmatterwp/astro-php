<?php
namespace AstroPHP\Internal\Generated;
final class C1128 {
public static function f1128($l0, $l1) {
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
do {
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l2 = ord($__astroPHP_M[$t8]);
$t9 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t9) { break 1; }
C1065::f1065($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t10 = (($l2 & 62) !== 8);
if ($t10) { break 2; }
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
do {
$t12 = (($l2 & 255) !== 8);
if ($t12) { break 1; }
do {
$t13 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
do {
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t15)[1])) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l2 < (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t18 = $l0 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3; $t20 = ((unpack('V', $__astroPHP_M, $t18)[1]) + $l2) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
C1100::f1100($l0, $l3);
$t21 = $l3 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l2 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l2 === 0);
if ($t22) { break 2; }
do {
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t23)[1])) & 0xFFFFFFFF;
$t24 = $l0 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l2 < (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t26 = $l0 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l3 + 4; $t28 = ((unpack('V', $__astroPHP_M, $t26)[1]) + $l2) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
break 2;
} while (false);
C1102::f1102($l0, $l3);
} while (false);
C1029::f1029($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l2 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l2 === 0);
if ($t30) { break 1; }
do {
$t31 = $l0 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t31)[1])) & 0xFFFFFFFF;
$t32 = $l0 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ($l2 < (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t34 = $l0 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 4; $t36 = ((unpack('V', $__astroPHP_M, $t34)[1]) + $l2) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
return;
} while (false);
C1902::f1902(1110828);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
