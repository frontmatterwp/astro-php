<?php
namespace AstroPHP\Internal\Generated;
final class C126 {
public static function f126($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = ($l1 >= 128);
if ($t1) { break 1; }
$l3 = 1;
break 2;
} while (false);
do {
$t2 = ($l1 >= 2048);
if ($t2) { break 1; }
$l3 = 2;
break 2;
} while (false);
$l3 = (($l1 < 65536)) ? 3 : 4;
} while (false);
do {
$l4 = $l3;
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l4 <= (((unpack('V', $__astroPHP_M, $t3)[1]) - $l2) & 0xFFFFFFFF));
if ($t4) { break 1; }
C91::f91($l0, $l2, $l4, 1, 1);
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF;
do {
do {
$t6 = ($l1 < 128);
if ($t6) { break 1; }
$l5 = ($l1 & 63) | 4294967168;
$l6 = $l1 >> (6 & 31);
do {
$t7 = ($l1 >= 2048);
if ($t7) { break 1; }
$t8 = $l3 + 1; $t9 = $l5; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$t10 = $l3; $t11 = $l6 | 192; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
break 3;
} while (false);
$l7 = $l1 >> (12 & 31);
$l6 = ($l6 & 63) | 4294967168;
do {
$t12 = ($l1 > 65535);
if ($t12) { break 1; }
$t13 = $l3 + 2; $t14 = $l5; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l3 + 1; $t16 = $l6; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l3; $t18 = $l7 | 224; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
break 3;
} while (false);
$t19 = $l3 + 3; $t20 = $l5; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l3 + 2; $t22 = $l6; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l3 + 1; $t24 = ($l7 & 63) | 4294967168; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$t25 = $l3; $t26 = ($l1 >> (18 & 31)) | 4294967280; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
break 2;
} while (false);
$t27 = $l3; $t28 = $l1; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
} while (false);
$t29 = $l0 + 8; $t30 = ($l4 + $l2) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
