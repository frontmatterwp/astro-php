<?php
namespace AstroPHP\Internal\Generated;
final class C1822 {
public static function f1822($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = (($l0 + 4294967292) & 0xFFFFFFFF); if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$l4 = $l3 & 4294967288;
$l3 = $l3 & 3;
$t1 = ($l4 < (((($l3) ? 4 : 8) + $l1) & 0xFFFFFFFF));
if ($t1) { break 1; }
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = ($l4 > (($l1 + 39) & 0xFFFFFFFF));
if ($t3) { break 3; }
} while (false);
C1823::f1823($l0);
return;
} while (false);
C1867::f1867(1151128, 46, 1151176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1151192, 46, 1151240);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
