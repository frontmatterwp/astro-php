<?php
namespace AstroPHP\Internal\Generated;
final class C14 {
public static function f14($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = (($l2 & 126) === 64);
if ($t1) { break 1; }
do {
do {
$t2 = ($l2 < 40);
if ($t2) { break 1; }
$t3 = ((($l2 + 4294967248) & 0xFFFFFFFF) <= 2);
if ($t3) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = $l1;
} while (false);
$l1 = $l1;
$t4 = ($l1 === 0);
if ($t4) { break 2; }
C10::f10($l0, $l1);
} while (false);
return;
} while (false);
C1902::f1902(1060332);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
