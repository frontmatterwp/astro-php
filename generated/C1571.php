<?php
namespace AstroPHP\Internal\Generated;
final class C1571 {
public static function f1571($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 5);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l3 = 0;
do {
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l4 !== $l2);
if ($t4) { break 1; }
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = C1937::f1937(unpack('V', $__astroPHP_M, $t5)[1], $l1, $l4);
$l3 = (int)(($t6 === 0));
} while (false);
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
