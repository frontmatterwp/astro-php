<?php
namespace AstroPHP\Internal\Generated;
final class C130 {
public static function f130($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$l3 = ($l1 & 1) ? $l2 : 0;
$t0 = ($l3 <= 89478485);
if ($t0) { break 1; }
$l2 = 0;
$l4 = 1;
break 2;
} while (false);
do {
do {
$l5 = __mul32($l3, 24);
$t1 = $l5;
if ($t1) { break 1; }
$l1 = 8;
$l2 = 0;
break 2;
} while (false);
C87::f87();
$l1 = $l5;
$l2 = 8;
$l4 = 1;
$t2 = C83::f83($l5, 8);
$l5 = $t2;
$t3 = ($l5 === 0);
if ($t3) { break 2; }
$l1 = $l5;
$l2 = $l3;
} while (false);
$l4 = 0;
} while (false);
$l2 = $l2;
$l1 = $l1;
do {
$t4 = ($l4 === 0);
if ($t4) { break 1; }
C1851::f1851($l2, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l0 + 8; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
