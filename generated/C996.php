<?php
namespace AstroPHP\Internal\Generated;
final class C996 {
public static function f996($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 8; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l5 = (($l1 < $l3)) ? $l1 : $l3;
$l6 = ($l2 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t2 = $l4 + 12; $t3 = $l6; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
$t4 = C1849::f1849(($l4 + 8) & 0xFFFFFFFF);
$l7 = $t4;
$l7 = (($l5 < $l7)) ? $l5 : $l7;
$t5 = $l7;
if ($t5) { break 1; }
$l7 = 1;
break 2;
} while (false);
$l8 = 0;
$l9 = 0;
do {
do {
$t6 = ($l7 === 1);
if ($t6) { break 1; }
$l10 = $l7 & 1;
$l11 = $l7 & 536870910;
$l7 = $l2;
$l8 = $l0;
$l9 = 0;
$l12 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l8 = $l8;
$t7 = $l8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l13 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l14 = unpack('V', $__astroPHP_M, $t8)[1];
$l15 = ($l13 - $l14) & 0xFFFFFFFF;
$l9 = $l9;
$t9 = $l7; $t10 = ($l15 - $l9) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l16 = ($l7 + 4) & 0xFFFFFFFF;
$t11 = (($l8 + 4) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l17 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l16;
$l16 = unpack('V', $__astroPHP_M, $t12)[1];
$l18 = ($l17 - $l16) & 0xFFFFFFFF;
$l9 = ((int)(($l13 < $l14))) | ((int)(($l15 < $l9)));
$t14 = $t13; $t15 = ($l18 - $l9) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l14 = ((int)(($l17 < $l16))) | ((int)(($l18 < $l9)));
$l9 = $l14;
$l13 = ($l12 + 2) & 0xFFFFFFFF;
$l12 = $l13;
$t16 = ($l11 !== $l13);
if ($t16) { continue 1; }
break;
}
$l8 = $l14;
$l9 = $l13;
$l7 = $l14;
$t17 = ($l10 === 0);
if ($t17) { break 2; }
} while (false);
$l7 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$l9 = ($l2 + $l7) & 0xFFFFFFFF;
$t18 = (($l0 + $l7) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l7 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l9; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l9;
$l9 = unpack('V', $__astroPHP_M, $t19)[1];
$l12 = ($l7 - $l9) & 0xFFFFFFFF;
$l8 = $l8;
$t21 = $t20; $t22 = ($l12 - $l8) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l7 = ((int)(($l7 < $l9))) | ((int)(($l12 < $l8)));
} while (false);
$l7 = $l7 ^ 1;
} while (false);
$l7 = $l7;
do {
$t23 = ($l1 > $l3);
if ($t23) { break 1; }
do {
do {
$t24 = ($l7 === 0);
if ($t24) { break 1; }
$t25 = ($l3 <= $l1);
if ($t25) { break 2; }
$l7 = ((($l3 << (2 & 31)) & 0xFFFFFFFF) - (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l8 = $l8;
$t26 = $l8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = unpack('V', $__astroPHP_M, $t26)[1];
if ($t27) { break 2; }
$l9 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l7 = $l9;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$t28 = ($l9 === 0);
if ($t28) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105512, 105, 1105632);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1867::f1867(1105580, 33, 1105616);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
