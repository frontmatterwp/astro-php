<?php
namespace AstroPHP\Internal\Generated;
final class C1774 {
public static function f1774($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l0 = ord($__astroPHP_M[$t1]);
$t2 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1139624; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 1139616; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = C1894::f1894($l1, unpack('V', $__astroPHP_M, $t2)[1], ord($__astroPHP_M[$t3]));
return $t4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
