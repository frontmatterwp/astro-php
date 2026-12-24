<?php
namespace AstroPHP\Internal\Generated;
final class C1023 {
public static function f1023($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$l4 = (int)(($l3 === 4294967294));
$l5 = ($l4) ? $l2 : $l1;
$t2 = $l5; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t4)[1]) === 0));
break 2;
} while (false);
$t5 = (($l4) ? (($l2 + 4) & 0xFFFFFFFF) : (($l1 + 4) & 0xFFFFFFFF)); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = (unpack('V', $__astroPHP_M, $t5)[1]) ^ 1;
} while (false);
do {
$t6 = $l5;
if ($t6) { break 1; }
C1008::f1008($l0, $l1, 0, 1);
return;
} while (false);
do {
$t7 = ($l3 === 4294967294);
if ($t7) { break 1; }
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
return;
} while (false);
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l1 = unpack('V', $__astroPHP_M, $t14)[1];
do {
do {
do {
do {
do {
do {
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t15)[1]) === 4294967295);
if ($t16) { break 1; }
$t17 = $l2 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
$l2 = $l1;
$l3 = 4294967295;
do {
do {
$t18 = $l1;
if ($t18 === 0) { break 8; } elseif ($t18 === 1) { break 1; } else { break 2; }
} while (false);
$t19 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
$l2 = 1;
break 3;
} while (false);
do {
do {
do {
$t20 = $l1;
if ($t20) { break 1; }
$l2 = 4;
$l5 = 0;
break 2;
} while (false);
C87::f87();
do {
$l5 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t21 = C83::f83($l5, 4);
$l2 = $t21;
$t22 = $l2;
if ($t22) { break 1; }
$l2 = $l5;
$l5 = 4;
$l3 = 1;
break 3;
} while (false);
$l2 = $l2;
$l5 = $l1;
} while (false);
$l3 = 0;
} while (false);
$l6 = $l5;
$l2 = $l2;
$t23 = $l3;
if ($t23) { break 3; }
do {
$t24 = $l1;
if ($t24) { break 1; }
$l5 = 0;
break 6;
} while (false);
$l5 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t25 = ($l5 === 0);
if ($t25) { break 4; }
__copy($__astroPHP_M, $l2, $l4, $l5);
break 4;
} while (false);
$l5 = $l1;
$t26 = $l2 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
} while (false);
$l3 = 4294967295;
break 4;
} while (false);
C1851::f1851($l6, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l1;
} while (false);
$l2 = $l2;
$l3 = $l6;
} while (false);
$t27 = $l0 + 8; $t28 = $l5; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 4; $t30 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = $l3; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
