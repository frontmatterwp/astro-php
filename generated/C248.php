<?php
namespace AstroPHP\Internal\Generated;
final class C248 {
public static function f248($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = C249::f249($l3, $l4);
$l5 = $t0;
do {
do {
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l6 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l7 >= 28);
if ($t3) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$l7 = (($l7 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t4 = $l6; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l7 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l6 + 16; $t7 = $l7; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l8 = $l7;
} while (false);
$l6 = $l8;
$l8 = $l6;
do {
$t8 = $l6;
if ($t8) { break 1; }
$t9 = C1786::f1786($l0, 4, 28);
$l8 = $t9;
} while (false);
do {
$l8 = $l8;
$t10 = $l8;
if ($t10) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l8 + 20; $t12 = 4294967295; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l8 + 16; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 12; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l8 + 8; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8 + 4; $t20 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l8; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
return $l8;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
