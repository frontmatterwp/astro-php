<?php
namespace AstroPHP\Internal\Generated;
final class C823 {
public static function f823($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l0 + 212; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = C1748::f1748(unpack('V', $__astroPHP_M, $t0)[1]);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 64; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = C821::f821($l2, ($l1 + $l2) & 0xFFFFFFFF);
$l2 = $t4;
do {
$t5 = $l0 + 172; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 164; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l1 !== (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C201::f201(($l0 + 164) & 0xFFFFFFFF);
} while (false);
$t8 = $l0 + 168; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = (((unpack('V', $__astroPHP_M, $t8)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 172; $t12 = ($l1 + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
