<?php
namespace AstroPHP\Internal\Generated;
final class C1777 {
public static function f1777($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
$t0 = $l1 & 255;
if ($t0) { break 1; }
do {
do {
$t1 = (__s32($l2) >= __s32(0));
if ($t1) { break 1; }
$l3 = 0;
$l4 = 1;
break 2;
} while (false);
do {
do {
$t2 = $l2;
if ($t2) { break 1; }
$l1 = 1;
$l3 = 0;
break 2;
} while (false);
C87::f87();
do {
$t3 = C86::f86($l2, 1);
$l1 = $t3;
$t4 = $l1;
if ($t4) { break 1; }
$l1 = $l2;
$l3 = 1;
$l4 = 1;
break 3;
} while (false);
$l1 = $l1;
$l3 = $l2;
} while (false);
$l4 = 0;
} while (false);
$l3 = $l3;
$l1 = $l1;
$t5 = ($l4 === 0);
if ($t5) { break 2; }
C1851::f1851($l3, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t6 = (__s32($l2) >= __s32(0));
if ($t6) { break 1; }
$l4 = 0;
$l5 = 1;
break 2;
} while (false);
do {
do {
$t7 = $l2;
if ($t7) { break 1; }
$l3 = 1;
$l4 = 0;
break 2;
} while (false);
C87::f87();
do {
$t8 = C83::f83($l2, 1);
$l3 = $t8;
$t9 = $l3;
if ($t9) { break 1; }
$l3 = $l2;
$l4 = 1;
$l5 = 1;
break 3;
} while (false);
$l3 = $l3;
$l4 = $l2;
} while (false);
$l5 = 0;
} while (false);
$l4 = $l4;
$l3 = $l3;
$t10 = $l5;
if ($t10) { break 2; }
$t11 = $l0 + 8; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
do {
$t17 = ($l2 === 0);
if ($t17) { break 1; }
__fill($__astroPHP_M, $l3, $l1, $l2);
} while (false);
$t18 = $l0 + 8; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
return;
} while (false);
$t20 = $l0 + 8; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 4; $t23 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0; $t25 = $l3; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
return;
} while (false);
C1851::f1851($l4, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
