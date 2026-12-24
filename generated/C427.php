<?php
namespace AstroPHP\Internal\Generated;
final class C427 {
public static function f427($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l0 = ord($__astroPHP_M[$t0]);
$t1 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1104644; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 1104628; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = C1894::f1894($l1, unpack('V', $__astroPHP_M, $t1)[1], ord($__astroPHP_M[$t2]));
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
