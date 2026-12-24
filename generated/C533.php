<?php
namespace AstroPHP\Internal\Generated;
final class C533 {
public static function f533($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l0 = $l0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t0 = C1578::f1578($l0);
$l0 = $t0;
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) + 4294967282) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 7; } elseif ($t2 === 3) { break 8; } elseif ($t2 === 4) { break 3; } elseif ($t2 === 5) { break 8; } elseif ($t2 === 6) { break 8; } elseif ($t2 === 7) { break 4; } elseif ($t2 === 8) { break 6; } else { break 8; }
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = ((unpack('V', $__astroPHP_M, $t3)[1]) + 8) & 0xFFFFFFFF;
continue 4;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = (unpack('V', $__astroPHP_M, $t4)[1]) + 41; $t6 = 1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
return;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l0 = ((unpack('V', $__astroPHP_M, $t7)[1]) + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = ((unpack('V', $__astroPHP_M, $t8)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (unpack('V', $__astroPHP_M, $t9)[1]) + 40; $t11 = 1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
break 2;
} while (false);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l0 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ord($__astroPHP_M[$t13]);
if ($t14) { break 1; }
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (unpack('V', $__astroPHP_M, $t15)[1]) + 41; $t17 = 1; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
return;
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
