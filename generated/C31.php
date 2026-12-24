<?php
namespace AstroPHP\Internal\Generated;
final class C31 {
public static function f31($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = $l2;
if ($t1 === 0) { break 7; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 1; } elseif ($t1 === 6) { break 1; } elseif ($t1 === 7) { break 1; } elseif ($t1 === 8) { break 1; } elseif ($t1 === 9) { break 1; } elseif ($t1 === 10) { break 1; } elseif ($t1 === 11) { break 1; } elseif ($t1 === 12) { break 1; } elseif ($t1 === 13) { break 1; } elseif ($t1 === 14) { break 1; } elseif ($t1 === 15) { break 1; } elseif ($t1 === 16) { break 1; } elseif ($t1 === 17) { break 1; } elseif ($t1 === 18) { break 1; } elseif ($t1 === 19) { break 1; } elseif ($t1 === 20) { break 1; } elseif ($t1 === 21) { break 1; } elseif ($t1 === 22) { break 1; } elseif ($t1 === 23) { break 1; } elseif ($t1 === 24) { break 1; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 1; } elseif ($t1 === 27) { break 1; } elseif ($t1 === 28) { break 1; } elseif ($t1 === 29) { break 1; } elseif ($t1 === 30) { break 1; } elseif ($t1 === 31) { break 1; } elseif ($t1 === 32) { break 1; } elseif ($t1 === 33) { break 1; } elseif ($t1 === 34) { break 1; } elseif ($t1 === 35) { break 1; } elseif ($t1 === 36) { break 1; } elseif ($t1 === 37) { break 1; } elseif ($t1 === 38) { break 1; } elseif ($t1 === 39) { break 1; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 6; } elseif ($t1 === 49) { break 6; } elseif ($t1 === 50) { break 6; } else { break 7; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
C11::f11($l0, ($l1 + 16) & 0xFFFFFFFF);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
C11::f11($l0, ($l1 + 16) & 0xFFFFFFFF);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
C10::f10($l0, ((unpack('V', $__astroPHP_M, $t4)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
return;
} while (false);
$t6 = ($l2 <= 47);
if ($t6) { break 2; }
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
$t8 = ($l2 !== 48);
if ($t8) { break 1; }
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
return;
} while (false);
C1902::f1902(1060268);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
