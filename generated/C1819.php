<?php
namespace AstroPHP\Internal\Generated;
final class C1819 {
public static function f1819($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
do {
$t0 = 0 + 1173740; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = ((((4294967248 - (unpack('V', $__astroPHP_M, $t0)[1])) & 0xFFFFFFFF) & 4294967287) + 4294967293) & 0xFFFFFFFF;
$l0 = (($l0 > 16)) ? $l0 : 16;
$t1 = ($l1 >= ((((($l3 < 4294967232)) ? $l3 : 4294967232) - $l0) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l3 = (($l1 < 11)) ? 16 : ((($l1 + 11) & 0xFFFFFFFF) & 4294967288);
$t2 = C1820::f1820(((($l0 + $l3) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF);
$l1 = $t2;
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$l2 = ($l1 + 4294967288) & 0xFFFFFFFF;
do {
do {
$l4 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t4 = $l4 & $l1;
if ($t4) { break 1; }
$l0 = $l2;
break 2;
} while (false);
$l5 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$l1 = (((($l4 + $l1) & 0xFFFFFFFF) & ((0 - $l0) & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$l0 = ($l1 + ((((($l1 - $l2) & 0xFFFFFFFF) > 16)) ? 0 : $l0)) & 0xFFFFFFFF;
$l1 = ($l0 - $l2) & 0xFFFFFFFF;
$l4 = (($l6 & 4294967288) - $l1) & 0xFFFFFFFF;
do {
$t6 = (($l6 & 3) === 0);
if ($t6) { break 1; }
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 4; $t9 = ($l4 | ((unpack('V', $__astroPHP_M, $t7)[1]) & 1)) | 2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l4 = ($l0 + $l4) & 0xFFFFFFFF;
$t10 = $l4 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l4 + 4; $t12 = (unpack('V', $__astroPHP_M, $t10)[1]) | 1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l5; $t15 = ($l1 | ((unpack('V', $__astroPHP_M, $t13)[1]) & 1)) | 2; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l4 = ($l2 + $l1) & 0xFFFFFFFF;
$t16 = $l4 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l4 + 4; $t18 = (unpack('V', $__astroPHP_M, $t16)[1]) | 1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C1826::f1826($l2, $l1);
break 2;
} while (false);
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l2 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l0 + 4; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0; $t23 = ($l2 + $l1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
do {
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l1 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = (($l1 & 3) === 0);
if ($t25) { break 1; }
$l2 = $l1 & 4294967288;
$t26 = ($l2 <= (($l3 + 16) & 0xFFFFFFFF));
if ($t26) { break 1; }
$t27 = $l0 + 4; $t28 = ($l3 | ($l1 & 1)) | 2; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l1 = ($l0 + $l3) & 0xFFFFFFFF;
$l3 = ($l2 - $l3) & 0xFFFFFFFF;
$t29 = $l1 + 4; $t30 = $l3 | 3; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l2 = ($l0 + $l2) & 0xFFFFFFFF;
$t31 = $l2 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l2 + 4; $t33 = (unpack('V', $__astroPHP_M, $t31)[1]) | 1; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C1826::f1826($l1, $l3);
} while (false);
$l2 = ($l0 + 8) & 0xFFFFFFFF;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
