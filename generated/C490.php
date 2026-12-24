<?php
namespace AstroPHP\Internal\Generated;
final class C490 {
public static function f490($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l5 >= 40);
if ($t2) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l5 = (($l5 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l5 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l6 = $l5;
} while (false);
$l4 = $l6;
$l6 = $l4;
do {
$t7 = $l4;
if ($t7) { break 1; }
$t8 = C1786::f1786($l0, 4, 40);
$l6 = $t8;
} while (false);
do {
$l6 = $l6;
$t9 = $l6;
if ($t9) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l6 + 4; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l6; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l6 + 8; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l6 + 16; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l3 + 16; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l6 + 24; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l3 + 24; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l6 + 32; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l6 + 36; $t27 = 4294967295; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
return $l6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
