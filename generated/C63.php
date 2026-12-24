<?php
namespace AstroPHP\Internal\Generated;
final class C63 {
public static function f63($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$l4 = ($l3 + (__mul32($l1, 24))) & 0xFFFFFFFF;
$t4 = $l2 + 12; $t5 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C101::f101($l2, ($l2 + 8) & 0xFFFFFFFF);
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
C111::f111($l7, 1060039, 1);
$l8 = 1;
do {
$l5 = $l5 & ((int)(($l6 === 0)));
$t9 = ($l5 !== 1);
if ($t9) { break 1; }
C111::f111($l7, 1060043, 1);
$l8 = 0;
} while (false);
$l6 = $l8;
$l7 = ($l1) ? (($l3 + 24) & 0xFFFFFFFF) : $l3;
$l8 = $l7;
do {
do {
$t10 = $l1;
if ($t10) { break 1; }
$l1 = $l8;
$l8 = $l6;
$l3 = 0;
break 2;
} while (false);
do {
$t11 = ($l5 === 0);
if ($t11) { break 1; }
$t12 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
C111::f111(unpack('V', $__astroPHP_M, $t12)[1], 1060041, 1);
} while (false);
do {
$t13 = C61::f61($l3, $l0);
$l3 = $t13;
$t14 = ($l3 === 0);
if ($t14) { break 1; }
$l1 = $l8;
$l8 = 2;
$l3 = $l3;
break 2;
} while (false);
$l1 = $l8;
$l8 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t15 = $l1;
$l1 = $l8;
$l3 = ($l1 + 24) & 0xFFFFFFFF;
$l1 = (int)(($l1 === $l4));
$l5 = ($l1) ? $t15 : $l3;
do {
$t16 = ($l1 === 0);
if ($t16) { break 1; }
$l1 = $l5;
$l8 = 2;
$l3 = 0;
break 3;
} while (false);
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
C111::f111(unpack('V', $__astroPHP_M, $t17)[1], 1060041, 1);
$l1 = $l5;
$l8 = $l3;
$t18 = C61::f61(($l3 + 4294967272) & 0xFFFFFFFF, $l0);
$l3 = $t18;
$t19 = ($l3 === 0);
if ($t19) { continue 1; }
break;
}
$l1 = $l5;
$l8 = 2;
$l3 = $l3;
} while (false);
$l8 = $l8;
$t20 = $l2 + 8; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l1 = $l3;
$l3 = $l1;
do {
$t22 = $l1;
if ($t22) { break 1; }
do {
$t23 = ($l8 === 0);
if ($t23) { break 1; }
$t24 = $l0; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
C111::f111(unpack('V', $__astroPHP_M, $t24)[1], 1060043, 1);
} while (false);
$l3 = 0;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
