<?php
namespace AstroPHP\Internal\Generated;
final class C1751 {
public static function f1751($l0, $l1, $l2) {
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
$l4 = ($l1 + ((int)(($l1 !== $l2)))) & 0xFFFFFFFF;
do {
do {
$t0 = ($l1 !== $l2);
if ($t0) { break 1; }
$l1 = $l4;
$l4 = 4294967295;
break 2;
} while (false);
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l5 = __s8_32(ord($__astroPHP_M[$t1]));
$t2 = (__s32($l5) <= __s32(4294967295));
if ($t2) { break 1; }
$l1 = $l4;
$l4 = $l5 & 255;
break 2;
} while (false);
$t3 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = (ord($__astroPHP_M[$t3])) & 63;
$l7 = $l5 & 31;
do {
$t4 = ($l5 > 4294967263);
if ($t4) { break 1; }
$l1 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = (($l7 << (6 & 31)) & 0xFFFFFFFF) | $l6;
break 2;
} while (false);
$t5 = $l4 + 1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l6 = (($l6 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t5])) & 63);
do {
$t6 = ($l5 >= 4294967280);
if ($t6) { break 1; }
$l1 = ($l4 + 2) & 0xFFFFFFFF;
$l4 = $l6 | (($l7 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l1 = ($l4 + 3) & 0xFFFFFFFF;
$t7 = $l4 + 2; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l4 = ((($l6 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t7])) & 63)) | ((($l7 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l1 = $l1;
do {
do {
do {
$l4 = $l4;
$t8 = ($l4 === 4294967295);
if ($t8) { break 1; }
$l5 = ($l2 - $l1) & 0xFFFFFFFF;
$l5 = (($l5 >> (2 & 31)) + ((int)((($l5 & 3) !== 0)))) & 0xFFFFFFFF;
C114::f114(($l3 + 4) & 0xFFFFFFFF, (((($l5 > 3)) ? $l5 : 3) + 1) & 0xFFFFFFFF, 0, 4, 4);
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 1);
if ($t11) { break 3; }
$t12 = $l3 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l6 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l6; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 12; $t16 = 1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 8; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 4; $t20 = $l5; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C1739::f1739(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
$t21 = $l3 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 4; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l0; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
break 2;
} while (false);
$t27 = $l0 + 8; $t28 = 0; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = 17179869184; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t31 = $l3 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
C1851::f1851($l5, unpack('V', $__astroPHP_M, $t31)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
