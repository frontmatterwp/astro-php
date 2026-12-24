<?php
namespace AstroPHP\Internal\Generated;
final class C1793 {
public static function f1793($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l0 === 1173264);
if ($t1) { break 1; }
$l0 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
C84::f84(unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1]);
$l0 = $l1;
$t6 = ($l1 !== 1173264);
if ($t6) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
