<?php
namespace AstroPHP\Internal\Generated;
final class C149 {
public static function f149($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C154::f154(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
C154::f154($l2, unpack('V', $__astroPHP_M, $t0)[1]);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 288; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l3 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = C473::f473(unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1], ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
C144::f144($l0, $t6);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
