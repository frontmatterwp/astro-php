<?php
namespace AstroPHP\Internal\Generated;
final class C1572 {
public static function f1572($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
return (int)(((unpack('V', $__astroPHP_M, $t0)[1]) === 1));
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
