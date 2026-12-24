<?php
namespace AstroPHP\Internal\Generated;
final class C1739 {
public static function f1739($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l3 = ($l1 + ((int)(($l1 !== $l2)))) & 0xFFFFFFFF;
do {
do {
$t0 = ($l1 !== $l2);
if ($t0) { break 1; }
$l1 = $l3;
$l4 = 4294967295;
break 2;
} while (false);
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = __s8_32(ord($__astroPHP_M[$t1]));
$t2 = (__s32($l4) <= __s32(4294967295));
if ($t2) { break 1; }
$l1 = $l3;
$l4 = $l4 & 255;
break 2;
} while (false);
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l5 = (ord($__astroPHP_M[$t3])) & 63;
$l6 = $l4 & 31;
do {
$t4 = ($l4 > 4294967263);
if ($t4) { break 1; }
$l1 = ($l3 + 1) & 0xFFFFFFFF;
$l4 = (($l6 << (6 & 31)) & 0xFFFFFFFF) | $l5;
break 2;
} while (false);
$t5 = $l3 + 1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t5])) & 63);
do {
$t6 = ($l4 >= 4294967280);
if ($t6) { break 1; }
$l1 = ($l3 + 2) & 0xFFFFFFFF;
$l4 = $l5 | (($l6 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l1 = ($l3 + 3) & 0xFFFFFFFF;
$t7 = $l3 + 2; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l4 = ((($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t7])) & 63)) | ((($l6 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l3 = $l1;
do {
$l4 = $l4;
$t8 = ($l4 === 4294967295);
if ($t8) { break 1; }
do {
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ($l1 !== (unpack('V', $__astroPHP_M, $t10)[1]));
if ($t11) { break 1; }
$l5 = ($l2 - $l3) & 0xFFFFFFFF;
C1776::f1776($l0, $l1, (((($l5 >> (2 & 31)) + ((int)((($l5 & 3) !== 0)))) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF, 4, 4);
} while (false);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = (((unpack('V', $__astroPHP_M, $t12)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; $t16 = ($l1 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l1 = $l3;
continue 2;
} while (false);
break;
}
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
