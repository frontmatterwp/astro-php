<?php
namespace AstroPHP\Internal\Generated;
final class C284 {
public static function f284($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 8; $t3 = ($l2 + 1) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 8; $t5 = ($l2 + 2) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l3 = ord($__astroPHP_M[$t6]);
$l4 = ($l2 + 3) & 0xFFFFFFFF;
$t7 = $l1 + 8; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (unpack('V', $__astroPHP_M, $t9)[1]) + 11; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) !== 1);
if ($t11) { break 1; }
$t12 = $l2 + 2; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = (((((ord($__astroPHP_M[$t12])) << (8 & 31)) & 0xFFFFFFFF) | $l3) !== 48575);
if ($t13) { break 1; }
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = (__s32((($l3 - $l4) & 0xFFFFFFFF)) >= __s32(1));
if ($t16) { break 2; }
do {
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l0 = ($l4 - $l3) & 0xFFFFFFFF;
$t20 = ((((unpack('V', $__astroPHP_M, $t18)[1]) - (unpack('V', $__astroPHP_M, $t19)[1])) & 0xFFFFFFFF) >= $l0);
if ($t20) { break 1; }
C1785::f1785($l2, $l0);
} while (false);
do {
$t21 = ($l0 === 0);
if ($t21) { break 1; }
$t22 = $l2 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t22)[1], $l3, $l0);
} while (false);
$t23 = $l2 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l0 = ((unpack('V', $__astroPHP_M, $t23)[1]) + $l0) & 0xFFFFFFFF;
$t24 = $l2 + 4; $t25 = $l0; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
do {
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ((((unpack('V', $__astroPHP_M, $t26)[1]) - $l0) & 0xFFFFFFFF) > 3);
if ($t27) { break 1; }
C1785::f1785($l2, 4);
} while (false);
$t28 = $l2 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = (unpack('V', $__astroPHP_M, $t28)[1]); $t30 = 1684432486; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l2 + 4; $t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) + 4) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l5; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
return;
} while (false);
C1867::f1867(1081444, 40, 1081484);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
