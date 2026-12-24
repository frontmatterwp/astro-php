<?php
namespace AstroPHP\Internal\Generated;
final class C990 {
public static function f990($l0, $l1) {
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
$l3 = 0;
do {
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 2; }
$l5 = __divu($l4, $l3);
$l3 = ($l5 + ((int)(((($l4 - (__mul32($l5, $l3))) & 0xFFFFFFFF) !== 0)))) & 0xFFFFFFFF;
} while (false);
$l6 = $l3;
$t4 = ($l6 > 1073741823);
if ($t4) { break 2; }
$l7 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t5 = ($l7 > 2147483644);
if ($t5) { break 2; }
do {
do {
$t6 = $l7;
if ($t6) { break 1; }
$l3 = 4;
$l4 = 0;
break 2;
} while (false);
C87::f87();
$l3 = $l7;
$l4 = 4;
$l5 = 1;
$t7 = C83::f83($l7, 4);
$l7 = $t7;
$t8 = ($l7 === 0);
if ($t8) { break 4; }
$l3 = $l7;
$l4 = $l6;
} while (false);
$l5 = 0;
break 3;
} while (false);
C1909::f1909(1110732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
$l5 = 1;
} while (false);
$l4 = $l4;
$l3 = $l3;
do {
$t9 = $l5;
if ($t9) { break 1; }
$t10 = $l2 + 12; $t11 = 0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 8; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 4; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C977::f977(($l2 + 4) & 0xFFFFFFFF, $l1);
$t16 = $l2 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1851::f1851($l4, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
