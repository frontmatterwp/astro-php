<?php
namespace AstroPHP\Internal\Generated;
final class C418 {
public static function f418($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l0 = $l0;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2 === 0) { break 5; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 3; } else { break 5; }
} while (false);
C1615::f1615($l2, ($l3 + 8) & 0xFFFFFFFF);
do {
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l0 === 0);
if ($t4) { break 1; }
$l0 = ($l0 << (5 & 31)) & 0xFFFFFFFF;
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = ((unpack('V', $__astroPHP_M, $t5)[1]) + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C418::f418($l4, $l1);
$l5 = ($l0 + 4294967264) & 0xFFFFFFFF;
$l0 = $l5;
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$t6 = $l5;
if ($t6) { continue 1; }
break;
}
} while (false);
$t7 = $l3 + 24; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l0 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l0 === 0);
if ($t8) { break 5; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 3;
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l0 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l6 = ($l0 + (((unpack('V', $__astroPHP_M, $t10)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = $l0;
$l7 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l7;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$t11 = $l5;
$l5 = ((int)(($l0 === 0))) | ((int)(($l0 === $l6)));
$l4 = ($l5) ? $t11 : $l7;
$l8 = 0;
do {
$t12 = $l5;
if ($t12) { break 1; }
$l5 = $l4;
$l7 = $l7;
$l8 = $l0;
$t13 = $l0; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 255);
if ($t14) { continue 2; }
} while (false);
do {
$l0 = $l8;
$t15 = ($l0 === 0);
if ($t15) { break 1; }
C418::f418($l0, $l1);
$l5 = $l4;
$l7 = $l4;
continue 2;
} while (false);
break;
}
$t16 = $l3 + 24; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l0 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l0 === 0);
if ($t17) { break 4; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
$l0 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C419::f419($l1, $l3);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
