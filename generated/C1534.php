<?php
namespace AstroPHP\Internal\Generated;
final class C1534 {
public static function f1534($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = ($l2 + 4294967248) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
do {
do {
$t2 = $l2;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C1251::f1251(unpack('V', $__astroPHP_M, $t3)[1], $l1);
return;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
C1272::f1272(unpack('V', $__astroPHP_M, $t4)[1], $l1);
return;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
C1275::f1275(unpack('V', $__astroPHP_M, $t5)[1], $l1);
return;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
C1276::f1276(unpack('V', $__astroPHP_M, $t6)[1], $l1);
return;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
C1277::f1277(unpack('V', $__astroPHP_M, $t7)[1], $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
