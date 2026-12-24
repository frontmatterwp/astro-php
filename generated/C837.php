<?php
namespace AstroPHP\Internal\Generated;
final class C837 {
public static function f837($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$l2 = 154;
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) + 4294967253) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 4; } elseif ($t4 === 2) { break 1; } else { break 4; }
} while (false);
do {
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (__s32((__s8_32(ord($__astroPHP_M[$t5])))) > __s32(4294967295));
if ($t6) { break 1; }
$t7 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$l2 = 155;
break 4;
} while (false);
$t8 = $l0 + 56; $t9 = ($l1 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l2 = 155;
break 3;
} while (false);
do {
$t10 = $l1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = (__s32((__s8_32(ord($__astroPHP_M[$t10])))) > __s32(4294967295));
if ($t11) { break 1; }
$t12 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t13 = $l0 + 56; $t14 = ($l1 + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
$l2 = 154;
} while (false);
$l1 = $l2;
do {
do {
$t15 = $l0 + 56; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l2 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l0 + 52; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l2 === (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
$t18 = $l2; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (((((ord($__astroPHP_M[$t18])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t19) { break 2; }
} while (false);
C466::f466($l0);
$s0 = $l1;
return $s0;
} while (false);
$t20 = $l0 + 56; $t21 = ($l2 + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C839::f839($l0);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
