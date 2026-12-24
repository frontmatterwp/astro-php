<?php
namespace AstroPHP\Internal\Generated;
final class C1643 {
public static function f1643($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (unpack('V', $__astroPHP_M, $t1)[1]); if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = C1796::f1796(unpack('V', $__astroPHP_M, $t2)[1]);
$t4 = (((($l1 - (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = __mul32((($t3 + (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF), 2480367069);
return ((__rotl32($l2, 15)) ^ $l2);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
