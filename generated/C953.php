<?php
namespace AstroPHP\Internal\Generated;
final class C953 {
public static function f953($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = ($l1 < 128);
if ($t0) { break 1; }
$t1 = $l2 + 12; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$l3 = (($l1 < 2048)) ? 2 : ((($l1 < 65536)) ? 3 : 4);
$l4 = ($l1 & 63) | 4294967168;
$l5 = $l1 >> (6 & 31);
do {
do {
$t3 = ($l1 > 2047);
if ($t3) { break 1; }
$t4 = $l2 + 13; $t5 = $l4; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l2 + 12; $t7 = $l5 | 192; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
break 2;
} while (false);
$l6 = $l1 >> (12 & 31);
$l5 = ($l5 & 63) | 4294967168;
do {
$t8 = ($l1 > 65535);
if ($t8) { break 1; }
$t9 = $l2 + 14; $t10 = $l4; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$t11 = $l2 + 13; $t12 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l2 + 12; $t14 = $l6 | 224; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
break 2;
} while (false);
$t15 = $l2 + 15; $t16 = $l4; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l2 + 14; $t18 = $l5; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l2 + 13; $t20 = ($l6 & 63) | 4294967168; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l2 + 12; $t22 = ($l1 >> (18 & 31)) | 4294967280; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
} while (false);
do {
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((((unpack('V', $__astroPHP_M, $t23)[1]) - (unpack('V', $__astroPHP_M, $t24)[1])) & 0xFFFFFFFF) >= $l3);
if ($t25) { break 1; }
C1785::f1785($l0, $l3);
} while (false);
do {
$t26 = ($l3 === 0);
if ($t26) { break 1; }
$t27 = $l0 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t27)[1], ($l2 + 12) & 0xFFFFFFFF, $l3);
} while (false);
$t28 = $l0 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l0 + 4; $t30 = ((unpack('V', $__astroPHP_M, $t28)[1]) + $l3) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
do {
$t31 = $l0 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l0 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) !== (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
C1788::f1788($l0);
} while (false);
$t34 = $l0 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (unpack('V', $__astroPHP_M, $t34)[1]); $t36 = $l1; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
$t37 = $l0 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l0 + 4; $t39 = ((unpack('V', $__astroPHP_M, $t37)[1]) + 1) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
