<?php
namespace AstroPHP\Internal\Generated;
final class C1835 {
public static function f1835($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = C1894::f1894($l1, unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1]);
$s0 = $t4;
return $s0;
} while (false);
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (unpack('V', $__astroPHP_M, $t7)[1]); if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = C1870::f1870(unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t9)[1], unpack('V', $__astroPHP_M, $t10)[1]);
return $t11;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
