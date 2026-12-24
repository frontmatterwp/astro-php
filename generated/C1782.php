<?php
namespace AstroPHP\Internal\Generated;
final class C1782 {
public static function f1782($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
do {
$l3 = ($l2 - $l1) & 0xFFFFFFFF;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 <= (((unpack('V', $__astroPHP_M, $t0)[1]) - $l4) & 0xFFFFFFFF));
if ($t2) { break 1; }
C1776::f1776($l0, $l4, $l3, 1, 1);
} while (false);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
do {
$t4 = ($l2 === $l1);
if ($t4) { break 1; }
$t5 = ($l3 === 0);
if ($t5) { break 1; }
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t6)[1]) + $l4) & 0xFFFFFFFF, $l1, $l3);
} while (false);
$t7 = $l0 + 8; $t8 = ($l4 + $l3) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
