<?php
namespace AstroPHP\Internal\Generated;
final class C1734 {
public static function f1734($l0, $l1, $l2) {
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
$l10 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = ($l1 + $l2) & 0xFFFFFFFF;
$l5 = ($l3 + 20) & 0xFFFFFFFF;
$l6 = $l1;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l7 = ($l6 + ((int)(($l6 !== $l4)))) & 0xFFFFFFFF;
do {
do {
$t0 = ($l6 !== $l4);
if ($t0) { break 1; }
$l6 = $l7;
$l7 = 4294967295;
break 2;
} while (false);
do {
$t1 = $l6; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l8 = __s8_32(ord($__astroPHP_M[$t1]));
$t2 = (__s32($l8) <= __s32(4294967295));
if ($t2) { break 1; }
$l6 = $l7;
$l7 = $l8 & 255;
break 2;
} while (false);
$t3 = $l7; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l9 = (ord($__astroPHP_M[$t3])) & 63;
$l10 = $l8 & 31;
do {
$t4 = ($l8 > 4294967263);
if ($t4) { break 1; }
$l6 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = (($l10 << (6 & 31)) & 0xFFFFFFFF) | $l9;
break 2;
} while (false);
$t5 = $l7 + 1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l9 = (($l9 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t5])) & 63);
do {
$t6 = ($l8 >= 4294967280);
if ($t6) { break 1; }
$l6 = ($l7 + 2) & 0xFFFFFFFF;
$l7 = $l9 | (($l10 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l6 = ($l7 + 3) & 0xFFFFFFFF;
$t7 = $l7 + 2; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l7 = ((($l9 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t7])) & 63)) | ((($l10 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l8 = $l6;
$l6 = $l7;
$t8 = ($l6 === 4294967295);
if ($t8) { break 2; }
C1912::f1912($l3, $l6);
do {
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = (unpack('V', $__astroPHP_M, $t9)[1]) | (unpack('V', $__astroPHP_M, $t10)[1]);
if ($t11) { break 1; }
$t12 = $l3; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l5; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l5 + 8; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 12; $t19 = 4294967296; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = C1931::f1931(($l3 + 12) & 0xFFFFFFFF);
$t21 = ($l6 !== $t20);
if ($t21) { break 1; }
$l6 = $l8;
$t22 = C1931::f1931(($l3 + 12) & 0xFFFFFFFF);
$t23 = ($t22 === 4294967295);
if ($t23) { continue 2; }
} while (false);
break;
}
C1853::f1853($l0, $l1, $l2);
break 2;
} while (false);
$t24 = $l0 + 8; $t25 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 4; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = 4294967295; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
