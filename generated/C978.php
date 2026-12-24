<?php
namespace AstroPHP\Internal\Generated;
final class C978 {
public static function f978($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l5 = (int)(($l4 === 4294967294));
$l6 = ($l5) ? $l3 : $l1;
$t2 = $l6; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l6 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = (int)(((unpack('V', $__astroPHP_M, $t4)[1]) === 0));
break 2;
} while (false);
$t5 = (($l5) ? (($l3 + 4) & 0xFFFFFFFF) : (($l1 + 4) & 0xFFFFFFFF)); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = (unpack('V', $__astroPHP_M, $t5)[1]) ^ 1;
} while (false);
do {
do {
do {
do {
do {
do {
$t6 = $l6;
if ($t6) { break 1; }
$t7 = !__ltu64($l2, 137438953472);
if ($t7) { break 2; }
C982::f982($l0, $l1, ((__shru64($l2, 5)) & 0xFFFFFFFF), (($l2 & 0xFFFFFFFF)) & 31);
return;
} while (false);
do {
$t8 = ($l4 === 4294967294);
if ($t8) { break 1; }
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
return;
} while (false);
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
do {
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ((unpack('V', $__astroPHP_M, $t16)[1]) === 4294967295);
if ($t17) { break 1; }
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$l3 = $l1;
$l4 = 4294967295;
do {
do {
$t19 = $l1;
if ($t19 === 0) { break 9; } elseif ($t19 === 1) { break 1; } else { break 2; }
} while (false);
$t20 = $l5; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l6 = unpack('V', $__astroPHP_M, $t20)[1];
$l3 = 1;
break 3;
} while (false);
do {
do {
do {
$t21 = $l1;
if ($t21) { break 1; }
$l3 = 4;
$l6 = 0;
break 2;
} while (false);
C87::f87();
do {
$l6 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t22 = C83::f83($l6, 4);
$l3 = $t22;
$t23 = $l3;
if ($t23) { break 1; }
$l3 = $l6;
$l6 = 4;
$l4 = 1;
break 3;
} while (false);
$l3 = $l3;
$l6 = $l1;
} while (false);
$l4 = 0;
} while (false);
$l7 = $l6;
$l3 = $l3;
$t24 = $l4;
if ($t24) { break 4; }
do {
$t25 = $l1;
if ($t25) { break 1; }
$l6 = 0;
break 7;
} while (false);
$l6 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t26 = ($l6 === 0);
if ($t26) { break 5; }
__copy($__astroPHP_M, $l3, $l5, $l6);
break 5;
} while (false);
$l6 = $l1;
$t27 = $l3 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l3 = unpack('V', $__astroPHP_M, $t27)[1];
} while (false);
$l4 = 4294967295;
break 5;
} while (false);
C1903::f1903(1105244, 17, 1105336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l7, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l1;
} while (false);
$l3 = $l3;
$l4 = $l7;
} while (false);
$t28 = $l0 + 8; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
