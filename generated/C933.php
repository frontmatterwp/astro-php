<?php
namespace AstroPHP\Internal\Generated;
final class C933 {
public static function f933($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$l8 = $l5;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l5 = $l8;
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l8 = ord($__astroPHP_M[$t0]);
$t1 = ($l8 === 10);
if ($t1) { break 1; }
do {
do {
$t2 = $l8;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 6; } elseif ($t2 === 2) { break 6; } elseif ($t2 === 3) { break 6; } elseif ($t2 === 4) { break 6; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 2; } elseif ($t2 === 7) { break 6; } elseif ($t2 === 8) { break 6; } elseif ($t2 === 9) { break 6; } elseif ($t2 === 10) { break 6; } elseif ($t2 === 11) { break 6; } elseif ($t2 === 12) { break 5; } else { break 6; }
} while (false);
$t3 = $l5 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C1615::f1615(($l7 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t3)[1]) + 8) & 0xFFFFFFFF);
$t4 = $l7 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l5 === 0);
if ($t5) { break 5; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t6 = $l7 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C933::f933($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l9 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l9;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t7 = $l9;
if ($t7) { continue 1; }
break 6;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l5 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
C932::f932($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroPHP_M, $t8)[1]) + 8) & 0xFFFFFFFF, $l6);
break 4;
} while (false);
$t9 = $l5 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
C933::f933($l0, $l1, $l2, $l3, $l4, ($l5 + 16) & 0xFFFFFFFF, $l6);
$l8 = ($l5 + 24) & 0xFFFFFFFF;
$t10 = $l5 + 24; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) !== 255);
if ($t11) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l5 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l5 + 8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 255);
if ($t14) { break 1; }
C932::f932($l0, $l1, $l2, $l3, $l4, ($l5 + 8) & 0xFFFFFFFF, $l6);
} while (false);
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
