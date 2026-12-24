<?php
namespace AstroPHP\Internal\Generated;
final class C1579 {
public static function f1579($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l0 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l0;
$l2 = $l1;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = ($l3 !== 24);
if ($t1) { break 1; }
$l0 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l2 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = $l2;
$l2 = $l2;
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 24);
if ($t4) { continue 1; }
break;
}
} while (false);
do {
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l0 = ord($__astroPHP_M[$t5]);
$t6 = ($l0 !== 7);
if ($t6) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l4 = 1;
do {
do {
$t7 = ($l0 === 27);
if ($t7) { break 1; }
$t8 = ($l3 === 49);
if ($t8) { break 2; }
$l4 = 0;
} while (false);
$s0 = $l4;
return $s0;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l0 = ((unpack('V', $__astroPHP_M, $t9)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
