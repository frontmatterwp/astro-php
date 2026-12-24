<?php
namespace AstroPHP\Internal\Generated;
final class C1889 {
public static function f1889($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l2 === 4294967295);
if ($t0) { break 1; }
$t1 = $l1 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (__indirect(unpack('V', $__astroPHP_M, $t1)[1], 'I32,I32->I32'))($l0, $l2);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t4 = $l3;
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (__indirect(unpack('V', $__astroPHP_M, $t5)[1], 'I32,I32,I32->I32'))($l0, $l3, $l4);
return $t6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
