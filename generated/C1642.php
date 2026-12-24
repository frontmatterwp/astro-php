<?php
namespace AstroPHP\Internal\Generated;
final class C1642 {
public static function f1642($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = C271::f271(unpack('V', $__astroPHP_M, $t1)[1], ((((unpack('V', $__astroPHP_M, $t2)[1]) - (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF);
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
