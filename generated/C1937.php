<?php
namespace AstroPHP\Internal\Generated;
final class C1937 {
public static function f1937($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
$t3 = ($l4 !== $l5);
if ($t3) { break 2; }
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t4 = ($l2 === 0);
if ($t4) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l4 - $l5) & 0xFFFFFFFF;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
