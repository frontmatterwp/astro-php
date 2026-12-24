<?php
namespace AstroPHP\Internal\Generated;
final class C733 {
public static function f733($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 72; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 24; $t2 = unpack('P', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
$t3 = $l0 + 64; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 16; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l0 + 56; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 44; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 206; if ($t9 < 0 || $t9 + 2 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 52; $t11 = (ord($__astroPHP_M[$t9]) | (ord($__astroPHP_M[$t9 + 1]) << 8)); if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = $l0 + 36; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 48; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 160; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l2 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l1 + 36; $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 32; $t19 = ($l2) ? 2147483649 : 2147483648; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C151::f151($l1, $l0);
C207::f207($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
do {
do {
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l0 = ord($__astroPHP_M[$t20]);
$t21 = (((($l0 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t21) { break 1; }
$t22 = C212::f212($l0);
$t23 = ($t22 === 0);
if ($t23) { break 2; }
} while (false);
$l2 = $l0 & 255;
$t24 = ($l2 === 5);
if ($t24) { break 1; }
$t25 = ($l2 === 109);
if ($t25) { break 1; }
$l0 = 0;
$t26 = ($l2 !== 88);
if ($t26) { break 2; }
} while (false);
$t27 = $l1 + 9; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l0 = (ord($__astroPHP_M[$t27])) ^ 1;
} while (false);
$__astroPHP_G0 = ($l1 + 64) & 0xFFFFFFFF;
return $l0 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
