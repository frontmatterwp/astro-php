<?php
namespace AstroPHP\Internal\Generated;
final class C100 {
public static function f100($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$l0 = ($l1 + (__mul32($l2, 24))) & 0xFFFFFFFF;
do {
$l1 = ($l1 + (__mul32($l2, 12))) & 0xFFFFFFFF;
$t2 = $l1 + 268; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$t4 = (($l1 + 268) & 0xFFFFFFFF) + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
C84::f84(unpack('V', $__astroPHP_M, $t4)[1], $l2, 1);
} while (false);
do {
do {
do {
do {
$t5 = $l0; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ord($__astroPHP_M[$t5]);
if ($t6 === 0) { break 4; } elseif ($t6 === 1) { break 4; } elseif ($t6 === 2) { break 4; } elseif ($t6 === 3) { break 2; } elseif ($t6 === 4) { break 3; } else { break 1; }
} while (false);
C102::f102(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l1 === 0);
if ($t8) { break 2; }
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
C84::f84(unpack('V', $__astroPHP_M, $t9)[1], $l1, 1);
return;
} while (false);
C105::f105(($l0 + 4) & 0xFFFFFFFF);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l1 === 0);
if ($t11) { break 1; }
$t12 = $l0 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
C84::f84(unpack('V', $__astroPHP_M, $t12)[1], __mul32($l1, 24), 8);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
