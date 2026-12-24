<?php
namespace AstroPHP\Internal\Generated;
final class C1578 {
public static function f1578($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l0 = $l0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l0;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l0 = (((ord($__astroPHP_M[$t0])) + 4294967272) & 0xFFFFFFFF) & 255;
$t1 = ($l0 >= 15);
if ($t1) { break 2; }
$t2 = (((31745 >> ($l0 & 31)) & 1) === 0);
if ($t2) { break 2; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 1116632; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l0 = ((unpack('V', $__astroPHP_M, $t3)[1]) + (ord($__astroPHP_M[$t4]))) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
