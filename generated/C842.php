<?php
namespace AstroPHP\Internal\Generated;
final class C842 {
public static function f842($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$l3 = (int)(($l1 < 128));
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t1 = ($l1 >= 2048);
if ($t1) { break 1; }
$l4 = 2;
break 2;
} while (false);
$l4 = (($l1 < 65536)) ? 3 : 4;
} while (false);
$l4 = $l4;
do {
do {
$t2 = $l3;
if ($t2) { break 1; }
$l3 = ($l1 & 63) | 4294967168;
$l5 = $l1 >> (6 & 31);
do {
$t3 = ($l1 >= 2048);
if ($t3) { break 1; }
$t4 = $l2 + 1; $t5 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l2; $t7 = $l5 | 192; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
break 3;
} while (false);
$l6 = $l1 >> (12 & 31);
$l5 = ($l5 & 63) | 4294967168;
do {
$t8 = ($l1 > 65535);
if ($t8) { break 1; }
$t9 = $l2 + 2; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$t11 = $l2 + 1; $t12 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l2; $t14 = $l6 | 224; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
break 3;
} while (false);
$t15 = $l2 + 3; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l2 + 2; $t18 = $l5; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l2 + 1; $t20 = ($l6 & 63) | 4294967168; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l2; $t22 = ($l1 >> (18 & 31)) | 4294967280; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
break 2;
} while (false);
$t23 = $l2; $t24 = $l1; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
} while (false);
$t25 = $l0 + 4; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
