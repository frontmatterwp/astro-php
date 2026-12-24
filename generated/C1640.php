<?php
namespace AstroPHP\Internal\Generated;
final class C1640 {
public static function f1640($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
$t0 = ($l2 < $l4);
if ($t0) { break 1; }
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l6 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l7 !== $l1);
if ($t3) { break 1; }
do {
$t4 = (($l2 & (($l2 + 4294967295) & 0xFFFFFFFF)) === 0);
if ($t4) { break 1; }
$l8 = 0;
break 3;
} while (false);
$l8 = 0;
$l9 = ($l5 - $l3) & 0xFFFFFFFF;
$t5 = ($l9 > ((2147483648 - $l2) & 0xFFFFFFFF));
if ($t5) { break 2; }
$l8 = 0;
do {
$t6 = ($l9 > $l7);
if ($t6) { break 1; }
$l8 = 0;
$l2 = (($l7 - $l9) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF);
$t7 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l2 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l6 + 16; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l8 = $l2;
} while (false);
$l2 = $l8;
$t11 = ($l2 === 0);
if ($t11) { break 1; }
do {
$t12 = $l3;
if ($t12) { break 1; }
$l8 = $l2;
break 3;
} while (false);
__copy($__astroPHP_M, $l2, $l1, $l3);
$l8 = $l2;
break 2;
} while (false);
$l2 = 0;
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l8 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l8 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l5 > $l7);
if ($t15) { break 1; }
$l2 = 0;
$l7 = (($l7 - $l5) & 0xFFFFFFFF) & ((0 - $l4) & 0xFFFFFFFF);
$t16 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l7 < (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
$t18 = $l8 + 16; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l2 = $l7;
} while (false);
$l8 = $l2;
$l2 = $l8;
do {
$t20 = $l8;
if ($t20) { break 1; }
$t21 = C1786::f1786($l0, $l4, $l5);
$l2 = $t21;
} while (false);
do {
$l2 = $l2;
$t22 = $l2;
if ($t22) { break 1; }
$l8 = 0;
break 2;
} while (false);
do {
$t23 = ($l3 === 0);
if ($t23) { break 1; }
__copy($__astroPHP_M, $l2, $l1, $l3);
} while (false);
$l8 = $l2;
} while (false);
do {
$l2 = $l8;
$t24 = $l2;
if ($t24) { break 1; }
C1855::f1855($l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
