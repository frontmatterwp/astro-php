<?php
namespace AstroPHP\Internal\Generated;
final class C1735 {
public static function f1735($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
$l4 = (int)(($l1 < 128));
$t0 = ($l4 === 0);
if ($t0) { break 1; }
$l5 = 1;
break 2;
} while (false);
do {
$t1 = ($l1 >= 2048);
if ($t1) { break 1; }
$l5 = 2;
break 2;
} while (false);
$l5 = (($l1 < 65536)) ? 3 : 4;
} while (false);
$l6 = $l5;
$l5 = 0;
$l7 = 0;
$l8 = 0;
$l9 = $l1;
do {
$t2 = $l4;
if ($t2) { break 1; }
$l8 = ($l1 & 63) | 4294967168;
$l9 = $l1 >> (6 & 31);
do {
$t3 = ($l1 > 2047);
if ($t3) { break 1; }
$l5 = 0;
$l7 = 0;
$l8 = $l8;
$l9 = $l9 | 192;
break 2;
} while (false);
$l4 = $l1 >> (12 & 31);
$l9 = ($l9 & 63) | 4294967168;
do {
$t4 = ($l1 > 65535);
if ($t4) { break 1; }
$l5 = 0;
$l7 = $l8;
$l8 = $l9;
$l9 = $l4 | 224;
break 2;
} while (false);
$l5 = ($l8 << (24 & 31)) & 0xFFFFFFFF;
$l7 = $l9;
$l8 = ($l4 & 63) | 4294967168;
$l9 = ($l1 >> (18 & 31)) | 240;
} while (false);
$t5 = $l0 + 24; $t6 = $l6; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
$t7 = $l0 + 16; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 12; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 8; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 20; $t18 = ((((($l7 & 255) << (16 & 31)) & 0xFFFFFFFF) | $l5) | ((($l8 & 255) << (8 & 31)) & 0xFFFFFFFF)) | ($l9 & 255); if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
