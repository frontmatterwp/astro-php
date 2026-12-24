<?php
namespace AstroPHP\Internal\Generated;
final class C368 {
public static function f368($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
do {
do {
do {
$t0 = $l0 + 52; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ((($l2 - $l3) & 0xFFFFFFFF) < 2);
if ($t2) { break 1; }
$t3 = $l3; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8))) === 11822);
if ($t4) { break 2; }
} while (false);
$t5 = ($l3 !== $l2);
if ($t5) { break 2; }
$l2 = 101;
break 3;
} while (false);
do {
do {
$t6 = $l3; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$l2 = (ord($__astroPHP_M[$t6]) | (ord($__astroPHP_M[$t6 + 1]) << 8));
$t7 = (($l2 & 32896) === 0);
if ($t7) { break 1; }
C822::f822(($l1 + 8) & 0xFFFFFFFF, ($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t8 = $l0 + 56; $t9 = ($l3 + 2) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 12; $t11 = $l2 >> (8 & 31); if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 8; $t13 = $l2 & 127; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) === 4294967295);
if ($t15) { break 3; }
$l2 = 102;
break 2;
} while (false);
$l2 = 101;
$t16 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = (((((ord($__astroPHP_M[$t16])) + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t17) { break 1; }
$t18 = C824::f824($l0);
$l2 = $t18;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
C1902::f1902(1079884);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
