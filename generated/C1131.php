<?php
namespace AstroPHP\Internal\Generated;
final class C1131 {
public static function f1131($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C1130::f1130(unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1], $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
