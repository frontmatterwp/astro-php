<?php
namespace AstroPHP\Internal\Generated;
final class C64 {
public static function f64($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 1);
if ($t2) { break 1; }
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C111::f111(unpack('V', $__astroPHP_M, $t3)[1], 1060041, 1);
} while (false);
$t4 = $l0 + 4; $t5 = 2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l0 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
C111::f111($l5, 1060026, 1);
$t9 = $l3; $t10 = 255; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
C5::f5($l3, $l4, $l3, $l0, $l1);
do {
$t11 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) !== 255);
if ($t12) { break 1; }
C111::f111($l5, 1060026, 1);
$t13 = $l3; $t14 = 255; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
} while (false);
$l0 = 0;
do {
$t15 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) === 255);
if ($t16) { break 1; }
$t17 = $l3; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l3 + 8; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = C108::f108(($l3 + 8) & 0xFFFFFFFF);
$l0 = $t20;
} while (false);
$l1 = $l0;
$l0 = $l1;
do {
$t21 = $l1;
if ($t21) { break 1; }
$t22 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
C111::f111(unpack('V', $__astroPHP_M, $t22)[1], 1060042, 1);
$t23 = C61::f61($l2, $l4);
$l0 = $t23;
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
