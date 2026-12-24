<?php
namespace AstroPHP\Internal\Generated;
final class C1928 {
public static function f1928($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = 0 + 1173748; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (unpack('V', $__astroPHP_M, $t2)[1]); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (__indirect(unpack('V', $__astroPHP_M, $t3)[1], 'I32,I32->I32'))(unpack('V', $__astroPHP_M, $t1)[1], $l1);
return $t4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
