<?php
namespace AstroPHP\Internal\Generated;
final class C945 {
public static function f945($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l0 = ord($__astroPHP_M[$t1]);
$t2 = C1894::f1894($l1, ($l0) ? 1101401 : 1101389, ($l0) ? 12 : 5);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
