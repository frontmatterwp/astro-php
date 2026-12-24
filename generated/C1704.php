<?php
namespace AstroPHP\Internal\Generated;
final class C1704 {
public static function f1704($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 > $l3);
if ($t2) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t3 = $l1 + 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = ($l2 - $l3) & 0xFFFFFFFF;
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = ((((($l3 << (4 & 31)) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
do {
do {
$l7 = $l3;
$t5 = (($l7 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = (((($l3 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t6) { break 1; }
$t7 = ($l3 === 95);
if ($t7) { break 2; }
$t8 = (($l3 > 96)) ? ((int)(($l3 < 123))) : ((($l3 > 64)) ? ((int)(($l3 < 91))) : ((int)(((($l3 + 4294967248) & 0xFFFFFFFF) < 10))));
if ($t8) { break 2; }
} while (false);
$t9 = $l1 + 24; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l3 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l2;
if ($t10) { break 3; }
$t11 = ($l3 !== $l4);
if ($t11) { break 3; }
$l2 = 0;
break 4;
} while (false);
$t12 = $l7; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 24; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 20; $t16 = ($l5 + $l2) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l3 = ($l7 + 16) & 0xFFFFFFFF;
$l7 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l7;
$t17 = ($l6 !== $l7);
if ($t17) { continue 1; }
break;
}
$l2 = 0;
break 2;
} while (false);
$t18 = $l1 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l7 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l3 < $l4);
if ($t20) { break 2; }
$t21 = ($l3 > $l2);
if ($t21) { break 2; }
do {
$t22 = ($l4 === $l2);
if ($t22) { break 1; }
do {
$t23 = ($l4 === 0);
if ($t23) { break 1; }
$t24 = (($l7 + $l4) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = (__s32((__s8_32(ord($__astroPHP_M[$t24])))) <= __s32(4294967231));
if ($t25) { break 4; }
} while (false);
$t26 = ($l3 === $l2);
if ($t26) { break 1; }
$t27 = (($l7 + $l3) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = (__s32((__s8_32(ord($__astroPHP_M[$t27])))) <= __s32(4294967231));
if ($t28) { break 3; }
} while (false);
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
$l2 = ($l7 + $l4) & 0xFFFFFFFF;
} while (false);
$t29 = $l0 + 4; $t30 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = $l2; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
return;
} while (false);
C1898::f1898($l7, $l2, $l4, $l3, 1117196);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
