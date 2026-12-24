<?php
namespace AstroPHP\Internal\Generated;
final class C1718 {
public static function f1718($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$l6 = $l5;
$t3 = $l1 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$l8 = $l7;
$l9 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l6;
$l11 = $l8;
$l12 = ($l3 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = $l9;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l6;
$l6 = 4294967295;
do {
$l13 = (int)(($l11 >= $l4));
$t4 = $l13;
if ($t4) { break 1; }
$t5 = $l12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$l8 = 4294967295;
do {
$l6 = $l6;
$t6 = ($l6 === 4294967295);
if ($t6) { break 1; }
$l8 = ((($l6 > 96)) ? ((int)(($l6 < 103))) : ((($l6 > 64)) ? ((int)(($l6 < 71))) : ((int)(((($l6 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l6 : 4294967295;
} while (false);
$l6 = $l8;
$t7 = ($l6 === 4294967295);
if ($t7) { break 2; }
$l6 = (($l6 > 57)) ? ((((($l6 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l6 + 4294967248) & 0xFFFFFFFF);
$t8 = ($l6 > 15);
if ($t8) { break 2; }
$t9 = ($l9 >= 268435456);
if ($t9) { break 5; }
$l9 = $l6 | (($l9 << (4 & 31)) & 0xFFFFFFFF);
$l6 = $l9;
$t10 = $l13;
if ($t10) { continue 1; }
break;
}
$t11 = $l12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l6 >= 128);
if ($t12) { break 2; }
$l6 = 1;
break 3;
} while (false);
$t13 = ($l11 !== $l7);
if ($t13) { break 5; }
$t14 = $l1 + 24; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) !== $l5);
if ($t15) { break 5; }
$t16 = $l0; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
return;
} while (false);
do {
$t18 = ($l6 >= 2048);
if ($t18) { break 1; }
$l6 = 2;
break 2;
} while (false);
$l6 = (($l6 < 65536)) ? 3 : 4;
} while (false);
$l8 = ($l11 + 1) & 0xFFFFFFFF;
$t19 = $l1 + 20; $t20 = $l8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l6 = ($l10 + $l6) & 0xFFFFFFFF;
$t21 = $l1 + 24; $t22 = $l6; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l6 = $l6;
$l8 = $l8;
$l9 = $l9;
continue 2;
} while (false);
break;
}
$t23 = $l1 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 24; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = C1725::f1725(($l6 + $l2) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t24)[1]) + $l6) & 0xFFFFFFFF);
$l6 = $t25;
$t26 = $l0; $t27 = 2; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 4; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
return;
} while (false);
$t30 = $l0 + 4; $t31 = $l9; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 1; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
