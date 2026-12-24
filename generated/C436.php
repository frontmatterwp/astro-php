<?php
namespace AstroPHP\Internal\Generated;
final class C436 {
public static function f436($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((unpack('P', $__astroPHP_M, $t1)[1]) & 256) !== 0);
if ($t2) { break 1; }
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t4 = $l1 + 308; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 304; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
do {
do {
$t6 = ($l2 === 0);
if ($t6) { break 1; }
do {
do {
$t7 = ($l3 > $l2);
if ($t7) { break 1; }
$l4 = (int)(($l3 === $l2));
break 2;
} while (false);
$t8 = (($l1 + $l2) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l4 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t8])))) > __s32(4294967231)));
} while (false);
$t9 = $l4;
if ($t9) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l4 = ($l3 - $l2) & 0xFFFFFFFF;
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
} while (false);
$l4 = $l4;
do {
do {
$l5 = $l5;
$t10 = ($l5 === 0);
if ($t10) { break 1; }
$t11 = C1770::f1770($l5, $l4, 1082224, 7);
$t12 = $t11;
if ($t12) { break 2; }
$t13 = C1770::f1770($l5, $l4, 1082231, 7);
$t14 = $t13;
if ($t14) { break 2; }
$t15 = C1770::f1770($l5, $l4, 1082238, 7);
$t16 = $t15;
if ($t16) { break 2; }
$l1 = 0;
$t17 = C1770::f1770($l5, $l4, 1082245, 7);
$t18 = $t17;
if ($t18) { break 2; }
break 3;
} while (false);
C1898::f1898($l1, $l3, $l2, $l3, 1082208);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l0 + 4; $t20 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 8; $t22 = ($l2 + 7) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l1 = 1;
} while (false);
$t23 = $l0; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
