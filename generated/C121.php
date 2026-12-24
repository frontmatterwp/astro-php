<?php
namespace AstroPHP\Internal\Generated;
final class C121 {
public static function f121($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C84::f84(unpack('V', $__astroPHP_M, $t2)[1], __mul32($l1, 24), 8);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
