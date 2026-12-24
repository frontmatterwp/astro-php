<?php
namespace AstroPHP\Internal\Generated;
final class C1129 {
public static function f1129($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 12; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$l4 = (int)(($l2 < 128));
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$l5 = 1;
break 2;
} while (false);
do {
$t3 = ($l2 >= 2048);
if ($t3) { break 1; }
$l5 = 2;
break 2;
} while (false);
$l5 = (($l2 < 65536)) ? 3 : 4;
} while (false);
$l5 = $l5;
do {
do {
$t4 = $l4;
if ($t4) { break 1; }
$l4 = ($l2 & 63) | 4294967168;
$l6 = $l2 >> (6 & 31);
do {
$t5 = ($l2 >= 2048);
if ($t5) { break 1; }
$t6 = $l3 + 13; $t7 = $l4; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l3 + 12; $t9 = $l6 | 192; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
break 3;
} while (false);
$l7 = $l2 >> (12 & 31);
$l6 = ($l6 & 63) | 4294967168;
do {
$t10 = ($l2 > 65535);
if ($t10) { break 1; }
$t11 = $l3 + 14; $t12 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l3 + 13; $t14 = $l6; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l3 + 12; $t16 = $l7 | 224; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
break 3;
} while (false);
$t17 = $l3 + 15; $t18 = $l4; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l3 + 14; $t20 = $l6; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l3 + 13; $t22 = ($l7 & 63) | 4294967168; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l3 + 12; $t24 = ($l2 >> (18 & 31)) | 4294967280; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
break 2;
} while (false);
$t25 = $l3 + 12; $t26 = $l2; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
} while (false);
$t27 = C1775::f1775($l0, $l1, ($l3 + 12) & 0xFFFFFFFF, $l5);
$l2 = $t27;
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
