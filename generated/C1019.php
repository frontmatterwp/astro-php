<?php
namespace AstroPHP\Internal\Generated;
final class C1019 {
public static function f1019($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
break 2;
} while (false);
do {
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 1);
if ($t5) { break 1; }
$l3 = 0;
$l4 = 4;
break 2;
} while (false);
$l3 = 1;
$l4 = ($l0 + 8) & 0xFFFFFFFF;
} while (false);
$t6 = $l2 + 4; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l4 = $l4;
$t8 = $l2 + 8; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l5 = $l3;
$l3 = (int)(($l5 !== 0));
$l6 = ($l4 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t10 = $l2 + 12; $t11 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
do {
do {
do {
$t12 = C1849::f1849(($l2 + 8) & 0xFFFFFFFF);
$l7 = $t12;
$t13 = (((($l7 < $l3)) ? $l7 : $l3) === 0);
if ($t13) { break 1; }
$t14 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l4; $t16 = ($l7 - $l1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = ($l7 >= $l1);
if ($t17) { break 1; }
$t18 = ($l5 < 2);
if ($t18) { break 2; }
$l1 = ((($l5 << (2 & 31)) & 0xFFFFFFFF) - (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l1;
$l3 = $l3;
$t19 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l3; $t21 = ($l1 + 4294967295) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1;
if ($t22) { break 2; }
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t23 = ($l4 === 0);
if ($t23) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l5;
if ($t24) { break 2; }
$l3 = ($l5) ? 4 : 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t25 = (((($l2 + 4) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = unpack('V', $__astroPHP_M, $t25)[1];
if ($t26) { break 2; }
$l1 = ($l3 + 4) & 0xFFFFFFFF;
$l3 = $l1;
$t27 = ($l1 === 4);
if ($t27) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105512, 105, 1105564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C984::f984($l0);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
