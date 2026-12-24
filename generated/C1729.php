<?php
namespace AstroPHP\Internal\Generated;
final class C1729 {
public static function f1729($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$l2 = (((($l1 << (2 & 31)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF) & 4294967288;
$l1 = ((($l1 + $l2) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF;
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C84::f84(((unpack('V', $__astroPHP_M, $t3)[1]) - $l2) & 0xFFFFFFFF, $l1, 8);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
