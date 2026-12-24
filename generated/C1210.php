<?php
namespace AstroPHP\Internal\Generated;
final class C1210 {
public static function f1210($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 1; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C1369::f1369(unpack('V', $__astroPHP_M, $t2)[1], $l1);
return;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C1487::f1487(unpack('V', $__astroPHP_M, $t3)[1], $l1);
return;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
C1488::f1488(unpack('V', $__astroPHP_M, $t4)[1], $l1);
return;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
C1489::f1489(unpack('V', $__astroPHP_M, $t5)[1], $l1);
return;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
C1490::f1490(unpack('V', $__astroPHP_M, $t6)[1], $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
