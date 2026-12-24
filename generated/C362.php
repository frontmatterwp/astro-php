<?php
namespace AstroPHP\Internal\Generated;
final class C362 {
public static function f362($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (__s32((__s8_32(ord($__astroPHP_M[$t3])))) > __s32(4294967295));
if ($t4) { break 2; }
$t5 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 3;
} while (false);
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l0 + 56; $t7 = ($l1 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 52; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l1 !== (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
$s0 = 119;
return $s0;
} while (false);
do {
do {
$t11 = $l1; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l2 = ord($__astroPHP_M[$t11]);
$t12 = ($l2 === 61);
if ($t12) { break 1; }
$l3 = 119;
$t13 = ($l2 !== 124);
if ($t13) { break 2; }
do {
do {
$t14 = $l1; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = (__s32((__s8_32(ord($__astroPHP_M[$t14])))) > __s32(4294967295));
if ($t15) { break 1; }
$t16 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = $l0 + 56; $t18 = ($l1 + 1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
do {
$t19 = $l0 + 56; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l0 + 52; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l1 !== (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
$s0 = 120;
return $s0;
} while (false);
$l3 = 120;
$t22 = $l1; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) !== 61);
if ($t23) { break 2; }
$t24 = $l0 + 56; $t25 = ($l1 + 1) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$s0 = 121;
return $s0;
} while (false);
do {
$t26 = $l1; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = (__s32((__s8_32(ord($__astroPHP_M[$t26])))) > __s32(4294967295));
if ($t27) { break 1; }
$t28 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$s0 = 122;
return $s0;
} while (false);
$t29 = $l0 + 56; $t30 = ($l1 + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l3 = 122;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
