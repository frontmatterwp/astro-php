<?php
namespace AstroPHP\Internal\Generated;
final class C852 {
public static function f852($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$l5 = ($l2 - $l4) & 0xFFFFFFFF;
$l2 = ($l5 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > 16)) ? $l2 : 16;
$l6 = (int)((__s32($l2) > __s32(4294967295)));
$t1 = ($l6 === 0);
if ($t1) { break 1; }
do {
do {
$t2 = $l1 + 216; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l7 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l8 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l8 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l2 <= $l9);
if ($t5) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = ($l9 - $l2) & 0xFFFFFFFF;
$t6 = $l8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l9 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l8 + 16; $t9 = $l9; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = $l9;
} while (false);
$l8 = $l1;
$l1 = $l8;
do {
$t10 = $l8;
if ($t10) { break 1; }
$t11 = C1786::f1786($l7, $l6, $l2);
$l1 = $t11;
} while (false);
$l1 = $l1;
$t12 = ($l1 === 0);
if ($t12) { break 2; }
$t13 = $l3 + 24; $t14 = $l7; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 16; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 12; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 20; $t20 = ($l1 + $l2) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
do {
$t21 = ($l2 >= $l5);
if ($t21) { break 1; }
C1785::f1785(($l3 + 12) & 0xFFFFFFFF, $l5);
} while (false);
do {
$t22 = ($l5 === 0);
if ($t22) { break 1; }
$t23 = $l3 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t23)[1], $l4, $l5);
} while (false);
$t24 = $l3 + 20; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 8; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l3 + 16; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l3 + 16; $t29 = ((unpack('V', $__astroPHP_M, $t27)[1]) + $l5) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 12; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1904::f1904(1079900, 30, ($l3 + 31) & 0xFFFFFFFF, 1080008, 1079932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
