<?php
namespace AstroPHP\Internal\Generated;
final class C1783 {
public static function f1783($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 12; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$l5 = (int)(($l3 < 128));
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$l6 = 1;
break 2;
} while (false);
do {
$t3 = ($l3 >= 2048);
if ($t3) { break 1; }
$l6 = 2;
break 2;
} while (false);
$l6 = (($l3 < 65536)) ? 3 : 4;
} while (false);
$l6 = $l6;
do {
do {
$t4 = $l5;
if ($t4) { break 1; }
$l5 = ($l3 & 63) | 4294967168;
$l7 = $l3 >> (6 & 31);
do {
$t5 = ($l3 >= 2048);
if ($t5) { break 1; }
$t6 = $l4 + 13; $t7 = $l5; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l4 + 12; $t9 = $l7 | 192; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
break 3;
} while (false);
$l8 = $l3 >> (12 & 31);
$l7 = ($l7 & 63) | 4294967168;
do {
$t10 = ($l3 > 65535);
if ($t10) { break 1; }
$t11 = $l4 + 14; $t12 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l4 + 13; $t14 = $l7; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l4 + 12; $t16 = $l8 | 224; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
break 3;
} while (false);
$t17 = $l4 + 15; $t18 = $l5; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l4 + 14; $t20 = $l7; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l4 + 13; $t22 = ($l8 & 63) | 4294967168; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l4 + 12; $t24 = ($l3 >> (18 & 31)) | 4294967280; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
break 2;
} while (false);
$t25 = $l4 + 12; $t26 = $l3; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
} while (false);
$l3 = 0;
do {
$t27 = ($l2 < $l6);
if ($t27) { break 1; }
$t28 = C1937::f1937(($l4 + 12) & 0xFFFFFFFF, $l1, $l6);
$l3 = (int)(($t28 === 0));
} while (false);
$t29 = $l0 + 4; $t30 = ($l2 - $l6) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = ($l3) ? (($l1 + $l6) & 0xFFFFFFFF) : 0; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
