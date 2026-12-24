<?php
namespace AstroPHP\Internal\Generated;
final class C1022 {
public static function f1022($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 & 33554432;
if ($t2) { break 1; }
do {
$t3 = $l2 & 67108864;
if ($t3) { break 1; }
$t4 = C1897::f1897($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = C1930::f1930($l0, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = C1907::f1907($l0, $l1);
return $t6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
