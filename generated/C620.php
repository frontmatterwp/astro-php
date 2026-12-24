<?php
namespace AstroPHP\Internal\Generated;
final class C620 {
public static function f620($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = C1565::f1565(((unpack('V', $__astroPHP_M, $t0)[1]) + 8) & 0xFFFFFFFF);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 44; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = C621::f621(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1]);
$l2 = $t6;
do {
$t7 = $l0 + 328; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l0 + 320; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l1 !== (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t10 = $l0 + 324; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = (((unpack('V', $__astroPHP_M, $t10)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 328; $t14 = ($l1 + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
