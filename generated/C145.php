<?php
namespace AstroPHP\Internal\Generated;
final class C145 {
public static function f145($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C144::f144($l0, $l1);
$t0 = $l0 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
C1612::f1612(($l2 + 12) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l4 >= 36);
if ($t3) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l4 = (($l4 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l4 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l0 = $l4;
} while (false);
$l3 = $l0;
$l0 = $l3;
do {
$t8 = $l3;
if ($t8) { break 1; }
$t9 = C1786::f1786($l1, 4, 36);
$l0 = $t9;
} while (false);
do {
$l0 = $l0;
$t10 = $l0;
if ($t10) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l5 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 20; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l6 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 28; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l7 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = $l2 + 36; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l8 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 44; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 32; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 24; $t19 = $l8; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l0 + 16; $t21 = $l7; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l0 + 8; $t23 = $l6; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l0; $t25 = $l5; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
