<?php
namespace AstroPHP\Internal\Generated;
final class C960 {
public static function f960($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
C208::f208($l0);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l2;
$t3 = $l2;
if ($t3) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
