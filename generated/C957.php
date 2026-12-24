<?php
namespace AstroPHP\Internal\Generated;
final class C957 {
public static function f957($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
C1781::f1781($l0, $l2);
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t2)[1]) + (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 8; $t6 = ((unpack('V', $__astroPHP_M, $t4)[1]) + $l2) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
