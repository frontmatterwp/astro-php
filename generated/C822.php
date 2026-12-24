<?php
namespace AstroPHP\Internal\Generated;
final class C822 {
public static function f822($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = __s8_32(ord($__astroPHP_M[$t2]));
$t3 = (__s32($l4) <= __s32(4294967295));
if ($t3) { break 1; }
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l4 & 255;
break 2;
} while (false);
$t4 = $l3 + 1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l6 = (ord($__astroPHP_M[$t4])) & 63;
$l7 = $l4 & 31;
do {
$t5 = ($l4 > 4294967263);
if ($t5) { break 1; }
$l5 = ($l3 + 2) & 0xFFFFFFFF;
$l3 = (($l7 << (6 & 31)) & 0xFFFFFFFF) | $l6;
break 2;
} while (false);
$t6 = $l3 + 2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l6 = (($l6 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t6])) & 63);
do {
$t7 = ($l4 >= 4294967280);
if ($t7) { break 1; }
$l5 = ($l3 + 3) & 0xFFFFFFFF;
$l3 = $l6 | (($l7 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l5 = ($l3 + 4) & 0xFFFFFFFF;
$t8 = $l3 + 3; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l3 = ((($l6 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t8])) & 63)) | ((($l7 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l6 = $l3;
$l3 = $l5;
$l4 = ($l3 + ((int)(($l3 !== $l2)))) & 0xFFFFFFFF;
do {
do {
$t9 = ($l3 !== $l2);
if ($t9) { break 1; }
$l3 = $l4;
$l2 = 4294967295;
break 2;
} while (false);
do {
$t10 = $l3; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l2 = __s8_32(ord($__astroPHP_M[$t10]));
$t11 = (__s32($l2) <= __s32(4294967295));
if ($t11) { break 1; }
$l3 = $l4;
$l2 = $l2 & 255;
break 2;
} while (false);
$t12 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l5 = (ord($__astroPHP_M[$t12])) & 63;
$l7 = $l2 & 31;
do {
$t13 = ($l2 > 4294967263);
if ($t13) { break 1; }
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = (($l7 << (6 & 31)) & 0xFFFFFFFF) | $l5;
break 2;
} while (false);
$t14 = $l4 + 1; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t14])) & 63);
do {
$t15 = ($l2 >= 4294967280);
if ($t15) { break 1; }
$l3 = ($l4 + 2) & 0xFFFFFFFF;
$l2 = $l5 | (($l7 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = ($l4 + 3) & 0xFFFFFFFF;
$t16 = $l4 + 2; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l2 = ((($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t16])) & 63)) | ((($l7 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l3 = $l3;
do {
$l2 = $l2;
$t17 = ($l2 !== 4294967295);
if ($t17) { break 1; }
$t18 = $l0; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
return;
} while (false);
$t20 = $l0 + 4; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0; $t23 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 8; $t25 = $l3; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
