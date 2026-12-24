<?php
namespace AstroPHP\Internal\Generated;
final class C988 {
public static function f988($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l2 >= ($l1 >> (1 & 31)));
if ($t3) { break 1; }
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
do {
do {
do {
$t5 = $l2;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 3; }
} while (false);
do {
$t6 = ($l1 === 0);
if ($t6) { break 1; }
C84::f84($l3, ($l1 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t7 = 0 + 1105360; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = 0 + 1105352; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
return;
} while (false);
$t13 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = unpack('V', $__astroPHP_M, $t13)[1];
do {
$t14 = ($l1 === 0);
if ($t14) { break 1; }
C84::f84($l3, ($l1 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t15 = $l0 + 8; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = 8589934591; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
return;
} while (false);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t19 = ($l1 <= $l4);
if ($t19) { break 1; }
$t20 = ($l2 > $l1);
if ($t20) { break 2; }
$l2 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t21 = C85::f85($l3, ($l1 << (2 & 31)) & 0xFFFFFFFF, 4, $l2);
$l1 = $t21;
$t22 = ($l1 === 0);
if ($t22) { break 3; }
$t23 = $l0; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 4; $t26 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
return;
} while (false);
C1871::f1871(1105444, 73, 1105480);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851(4, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
