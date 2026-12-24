<?php
namespace AstroPHP\Internal\Generated;
final class C1726 {
public static function f1726($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
C1778::f1778($l0, $l1, $l2 >> (2 & 31));
do {
$l3 = $l2 & 3;
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l4 = $l2 & 28;
$l1 = ($l1 + $l4) & 0xFFFFFFFF;
$l0 = ($l0 + $l4) & 0xFFFFFFFF;
$l4 = 0;
do {
$t1 = ($l3 === 1);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$l3 = (ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8));
$t3 = $l1; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$t4 = $l0; $t5 = (ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8)); if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255);
$t6 = $l1; $t7 = $l3; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$l4 = 2;
} while (false);
$l3 = $l4;
$t8 = (($l2 & 1) === 0);
if ($t8) { break 1; }
$l2 = ($l0 + $l3) & 0xFFFFFFFF;
$t9 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l0 = ord($__astroPHP_M[$t9]);
$l1 = ($l1 + $l3) & 0xFFFFFFFF;
$t10 = $l1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = $l2; $t12 = ord($__astroPHP_M[$t10]); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l1; $t14 = $l0; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
