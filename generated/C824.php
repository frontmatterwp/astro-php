<?php
namespace AstroPHP\Internal\Generated;
final class C824 {
public static function f824($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((((ord($__astroPHP_M[$t3])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t4) { break 2; }
} while (false);
C466::f466($l0);
break 2;
} while (false);
$t5 = $l0 + 56; $t6 = ($l1 + 1) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
C839::f839($l0);
} while (false);
do {
$t7 = $l0 + 56; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l0 + 52; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l1 === (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l2 = ord($__astroPHP_M[$t10]);
$t11 = (($l2 | 32) !== 101);
if ($t11) { break 1; }
do {
do {
$t12 = (__s32((__s8_32($l2 & 255))) > __s32(4294967295));
if ($t12) { break 1; }
$t13 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t14 = $l0 + 56; $t15 = ($l1 + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$t16 = C837::f837($l0);
} while (false);
$t17 = C836::f836($l0, 150);
return $t17;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
