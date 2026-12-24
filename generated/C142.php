<?php
namespace AstroPHP\Internal\Generated;
final class C142 {
public static function f142($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
C138::f138($l1);
$t0 = $l1 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
C1606::f1606(($l0 + 4) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t0)[1]);
$t1 = $l0; $t2 = 1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
