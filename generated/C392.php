<?php
namespace AstroPHP\Internal\Generated;
final class C392 {
public static function f392($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
$t1 = ($l1 + 4294967293) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 1; } elseif ($t1 === 4) { break 1; } elseif ($t1 === 5) { break 1; } elseif ($t1 === 6) { break 1; } elseif ($t1 === 7) { break 1; } elseif ($t1 === 8) { break 3; } else { break 1; }
} while (false);
C1867::f1867(1078912, 40, 1079552);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = C425::f425(unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1]);
$s0 = $t4;
return $s0;
} while (false);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = C426::f426($l1, unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
return $t7;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
