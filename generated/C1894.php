<?php
namespace AstroPHP\Internal\Generated;
final class C1894 {
public static function f1894($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (unpack('V', $__astroPHP_M, $t1)[1]) + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (__indirect(unpack('V', $__astroPHP_M, $t2)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroPHP_M, $t0)[1], $l1, $l2);
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
