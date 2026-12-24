<?php
namespace AstroPHP\Internal\Generated;
final class C330 {
public static function f330($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (ord($__astroPHP_M[$t3])) + 1094592; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5) { break 1; }
$t6 = C818::f818($l0);
$l4 = $t6;
break 3;
} while (false);
do {
do {
do {
$t7 = $l0 + 60; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t8 = ($l5 >= $l4);
if ($t8) { break 1; }
$l6 = $l4;
break 2;
} while (false);
$l7 = $l2;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l7;
$l9 = $l4;
$l10 = ($l9 + 32) & 0xFFFFFFFF;
$l4 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l4;
$l4 = ($l8 + $l7) & 0xFFFFFFFF;
$t9 = (($l4 + 1) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l6 = ord($__astroPHP_M[$t9]);
$t10 = $l6 + 1094848; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ord($__astroPHP_M[$t10]);
if ($t11) { break 2; }
$t12 = (($l4 + 2) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l6 = ord($__astroPHP_M[$t12]);
$t13 = $l6 + 1094848; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ord($__astroPHP_M[$t13]);
if ($t14) { break 5; }
$t15 = (($l4 + 3) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l6 = ord($__astroPHP_M[$t15]);
$t16 = $l6 + 1094848; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ord($__astroPHP_M[$t16]);
if ($t17) { break 4; }
$t18 = (($l4 + 4) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l4 = ord($__astroPHP_M[$t18]);
$t19 = $l4 + 1094848; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ord($__astroPHP_M[$t19]);
if ($t20) { break 3; }
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l4 = $l7;
$t21 = ($l7 === 32);
if ($t21) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l9;
$l4 = $l6;
$l7 = $l7;
break 7;
} while (false);
$l3 = $l9;
$l4 = $l4;
$l7 = ($l7 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l3 = $l9;
$l4 = $l6;
$l7 = ($l7 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l3 = $l9;
$l4 = $l6;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l6 = $l10;
$l7 = ($l8 + 32) & 0xFFFFFFFF;
$l4 = $l10;
$t22 = ($l5 >= $l10);
if ($t22) { continue 1; }
break;
}
} while (false);
do {
$l4 = $l6;
$t23 = ($l4 === $l3);
if ($t23) { break 1; }
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$t24 = (($l4 + $l7) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l8 = ord($__astroPHP_M[$t24]);
$t25 = $l8 + 1094848; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ord($__astroPHP_M[$t25]);
if ($t26) { break 2; }
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l8;
$t27 = ((($l4 + $l8) & 0xFFFFFFFF) === $l3);
if ($t27) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l4;
$l4 = $l8;
$l7 = $l7;
break 2;
} while (false);
$t28 = $l0 + 56; $t29 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l4 = 166;
break 3;
} while (false);
$t30 = $l0 + 56; $t31 = ($l3 + $l7) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
do {
$l4 = $l4;
$t32 = (__s32((__s8_32($l4 & 255))) > __s32(4294967295));
if ($t32) { break 1; }
C289::f289(($l1 + 8) & 0xFFFFFFFF, $l0, $l2);
$l4 = 166;
break 3;
} while (false);
do {
$t33 = ($l4 !== 92);
if ($t33) { break 1; }
C288::f288($l1, $l0, $l2, 0);
} while (false);
$l4 = 166;
break 2;
} while (false);
C287::f287($l0);
$l4 = 1;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
