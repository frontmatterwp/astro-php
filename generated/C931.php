<?php
namespace AstroPHP\Internal\Generated;
final class C931 {
public static function f931($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l7 = 0;
do {
do {
do {
do {
do {
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l7 = ord($__astroPHP_M[$t0]);
$t1 = ($l7 + 4294967285) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 4; } elseif ($t1 === 8) { break 3; } else { break 1; }
} while (false);
$t2 = ($l7 !== 64);
if ($t2) { break 3; }
$t3 = $l5 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C932::f932($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroPHP_M, $t3)[1]) + 8) & 0xFFFFFFFF, $l6);
return;
} while (false);
$t4 = $l5 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = (unpack('V', $__astroPHP_M, $t4)[1]) + 20; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
C930::f930($l0, $l1, $l2, $l3, $l4, unpack('V', $__astroPHP_M, $t5)[1], $l6);
return;
} while (false);
$t6 = $l5 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = (unpack('V', $__astroPHP_M, $t6)[1]) + 52; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l5 === 0);
if ($t8) { break 2; }
C930::f930($l0, $l1, $l2, $l3, $l4, $l5, $l6);
return;
} while (false);
C932::f932($l0, $l1, $l2, $l3, $l4, $l5, $l6);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
