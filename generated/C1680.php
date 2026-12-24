<?php
namespace AstroPHP\Internal\Generated;
final class C1680 {
public static function f1680($l0, $l1) {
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
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l3 < $l4);
if ($t3) { break 1; }
$l5 = 0;
$l6 = 1;
break 2;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = ((((($l3 << (4 & 31)) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l6 = 0;
$l8 = $l3;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l8;
$l6 = $l6;
$l8 = 4294967295;
do {
$l7 = $l7;
$t5 = (($l7 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t6) { break 1; }
$l8 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l8;
$t7 = ($l5 === 4294967295);
if ($t7) { break 3; }
$l8 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t8 = ($l8 > 15);
if ($t8) { break 3; }
$t9 = ($l6 >= 268435456);
if ($t9) { break 2; }
$t10 = $l7; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 24; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l5 = ($l9 + 1) & 0xFFFFFFFF;
$t13 = $l1 + 20; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l7 = ($l7 + 16) & 0xFFFFFFFF;
$l9 = $l8 | (($l6 << (4 & 31)) & 0xFFFFFFFF);
$l6 = $l9;
$l8 = $l5;
$t15 = ($l5 < $l4);
if ($t15) { continue 1; }
break;
}
$l5 = $l9;
$l6 = $l4;
break 3;
} while (false);
$t16 = $l1 + 56; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l1 + 24; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = C1663::f1663(($l5 + $l2) & 0xFFFFFFFF, ($l5 + (unpack('V', $__astroPHP_M, $t17)[1])) & 0xFFFFFFFF, 1116992, 3);
$l5 = $t18;
$t19 = $l0; $t20 = 2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 4; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
return;
} while (false);
$l5 = $l6;
$l6 = $l9;
} while (false);
$l5 = $l5;
$l6 = (int)(($l6 === $l3));
} while (false);
$l5 = $l5;
do {
$t23 = ($l6 === 0);
if ($t23) { break 1; }
$t24 = $l1 + 24; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) !== $l2);
if ($t25) { break 1; }
$t26 = $l0; $t27 = 0; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
return;
} while (false);
$t28 = $l0 + 4; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0; $t31 = 1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
