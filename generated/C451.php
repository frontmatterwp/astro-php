<?php
namespace AstroPHP\Internal\Generated;
final class C451 {
public static function f451($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
$t1 = $l1 + 553; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
$t2 = $l4 & 16;
if ($t2) { break 1; }
C177::f177(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l5 = ord($__astroPHP_M[$t4]);
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) === 100);
if ($t6) { break 2; }
$l1 = $l5;
$l3 = $l4;
break 5;
} while (false);
$t7 = $l1 + 553; $t8 = $l4 & 239; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
C177::f177(($l2 + 24) & 0xFFFFFFFF, $l1, 1);
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 24; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l5 = ord($__astroPHP_M[$t10]);
$t11 = $l1 + 296; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) === 100);
if ($t12) { break 2; }
$l1 = $l5;
$l3 = $l4;
break 4;
} while (false);
C491::f491($l2, $l1, $l3, $l5, $l4);
$t13 = $l2 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
break 2;
} while (false);
C491::f491(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, $l5, $l4);
$t14 = $l2 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 553; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 553; $t17 = (ord($__astroPHP_M[$t15])) | 16; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$l3 = $l3;
} while (false);
$l1 = 25;
$l3 = $l3;
} while (false);
$t18 = $l0; $t19 = $l1; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l0 + 4; $t21 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
