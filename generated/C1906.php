<?php
namespace AstroPHP\Internal\Generated;
final class C1906 {
public static function f1906($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = C1870::f1870(unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1]);
return $t4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
