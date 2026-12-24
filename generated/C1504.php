<?php
namespace AstroPHP\Internal\Generated;
final class C1504 {
public static function f1504($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = $l0; $t3 = unpack('P', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
