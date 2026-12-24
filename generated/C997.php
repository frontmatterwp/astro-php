<?php
namespace AstroPHP\Internal\Generated;
final class C997 {
public static function f997($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = $l2;
$l5 = $l4;
$l6 = 4294967295;
do {
do {
do {
do {
$t0 = $l2;
if ($t0 === 0) { break 3; } elseif ($t0 === 1) { break 1; } else { break 2; }
} while (false);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l7 = unpack('V', $__astroPHP_M, $t1)[1];
$l5 = 1;
$l6 = 4294967295;
break 2;
} while (false);
do {
do {
do {
$t2 = $l4;
if ($t2) { break 1; }
$l7 = 4;
$l5 = 0;
break 2;
} while (false);
C87::f87();
do {
$l5 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t3 = C83::f83($l5, 4);
$l7 = $t3;
$t4 = $l7;
if ($t4) { break 1; }
$l7 = $l5;
$l5 = 4;
$l6 = 1;
break 3;
} while (false);
$l7 = $l7;
$l5 = $l4;
} while (false);
$l6 = 0;
} while (false);
$l8 = $l5;
$l5 = $l7;
$t5 = $l6;
if ($t5) { break 2; }
do {
do {
$t6 = $l4;
if ($t6) { break 1; }
$l7 = 0;
break 2;
} while (false);
do {
$l2 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t7 = ($l2 === 0);
if ($t7) { break 1; }
__copy($__astroPHP_M, $l5, $l1, $l2);
} while (false);
$l7 = $l4;
} while (false);
$l5 = $l5;
$l6 = $l8;
} while (false);
$t8 = $l3 + 12; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 8; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 4; $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C984::f984(($l3 + 4) & 0xFFFFFFFF);
$t14 = $l3 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
do {
do {
$t16 = $l3 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l2 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l2 === 4294967295);
if ($t17) { break 1; }
$l6 = (int)(($l7 === 0));
break 2;
} while (false);
$l6 = $l5 ^ 1;
} while (false);
do {
do {
$t18 = $l6 & 1;
if ($t18) { break 1; }
$t19 = $l0 + 8; $t20 = $l7; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 4; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 12; $t26 = 2; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
break 2;
} while (false);
$t27 = 0 + 1105504; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = 0 + 1105496; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = ((($l2 + 4294967295) & 0xFFFFFFFF) > 4294967293);
if ($t33) { break 1; }
C84::f84($l5, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1851::f1851($l8, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
