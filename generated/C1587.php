<?php
namespace AstroPHP\Internal\Generated;
final class C1587 {
public static function f1587($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 24; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
return ((unpack('V', $__astroPHP_M, $t0)[1]) + ((int)(((unpack('V', $__astroPHP_M, $t1)[1]) !== 0)))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
