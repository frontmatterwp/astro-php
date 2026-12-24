<?php
namespace AstroPHP\Internal\Generated;
final class C977 {
public static function f977($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 2; }
$l4 = __divu($l2, $l3);
$l3 = ($l4 + ((int)(((($l2 - (__mul32($l4, $l3))) & 0xFFFFFFFF) !== 0)))) & 0xFFFFFFFF;
} while (false);
do {
$l3 = $l3;
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l3 <= (((unpack('V', $__astroPHP_M, $t4)[1]) - $l4) & 0xFFFFFFFF));
if ($t6) { break 1; }
C975::f975($l0, $l4, $l3, 4, 4);
} while (false);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l8 = $l3;
do {
do {
$l3 = $l2;
$t12 = $l3;
if ($t12) { break 1; }
$l2 = $l1;
$l3 = 0;
$l9 = 0;
break 2;
} while (false);
$l4 = (($l3 < $l6)) ? $l3 : $l6;
$l2 = ($l1 + $l4) & 0xFFFFFFFF;
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
$l4 = $l4;
$l9 = $l1;
} while (false);
$l1 = $l4;
$l10 = $l3;
$l11 = $l2;
do {
$l3 = $l9;
$t13 = ($l3 === 0);
if ($t13) { break 1; }
do {
do {
$t14 = $l1;
if ($t14) { break 1; }
$l12 = 0;
break 2;
} while (false);
$l13 = $l1 & 3;
$l4 = ($l3 + $l1) & 0xFFFFFFFF;
$t15 = $l5; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l3 = (ord($__astroPHP_M[$t15])) & 31;
do {
do {
$t16 = ($l1 >= 4);
if ($t16) { break 1; }
$l14 = 0;
$l2 = $l4;
break 2;
} while (false);
$l2 = $l1 & 4294967292;
$l1 = 0;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l2 = $l12;
$t17 = ($l1 << ($l3 & 31)) & 0xFFFFFFFF;
$l1 = $l4;
$t18 = (($l1 + 4294967295) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (($l1 + 4294967294) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = (($l1 + 4294967293) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l9 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t21 = $l9; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l15 = ((((((((($t17 | (ord($__astroPHP_M[$t18]))) << ($l3 & 31)) & 0xFFFFFFFF) | (ord($__astroPHP_M[$t19]))) << ($l3 & 31)) & 0xFFFFFFFF) | (ord($__astroPHP_M[$t20]))) << ($l3 & 31)) & 0xFFFFFFFF) | (ord($__astroPHP_M[$t21]));
$l1 = $l15;
$l4 = $l9;
$t22 = $l12;
if ($t22) { continue 1; }
break;
}
$l14 = $l15;
$l2 = $l9;
$l12 = $l15;
$t23 = ($l13 === 0);
if ($t23) { break 2; }
} while (false);
$l1 = $l13;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l4 = $l14;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l9;
$l12 = $l2;
$l2 = ($l12 + 4294967295) & 0xFFFFFFFF;
$t24 = $l12; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l12 = (($l4 << ($l3 & 31)) & 0xFFFFFFFF) | (ord($__astroPHP_M[$t24]));
$l4 = $l12;
$l12 = $l12;
$t25 = $l9;
if ($t25) { continue 1; }
break;
}
} while (false);
$t26 = (($l7 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t27 = $l12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l3 = ($l8 + 1) & 0xFFFFFFFF;
$l1 = $l11;
$l2 = $l10;
continue 2;
} while (false);
break;
}
$t28 = $l0 + 8; $t29 = $l8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
return;
} while (false);
C1909::f1909(1110732);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
