<?php
namespace AstroPHP\Internal\Generated;
final class C279 {
public static function f279($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = ((__divs32((((unpack('V', $__astroPHP_M, $t0)[1]) - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF), 24)) + 1) & 0xFFFFFFFF;
$l1 = ($l1) ? $l1 : 4294967295;
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 <= (((unpack('V', $__astroPHP_M, $t2)[1]) - $l2) & 0xFFFFFFFF));
if ($t4) { break 1; }
C387::f387($l0, $l2, $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
