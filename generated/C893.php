<?php
namespace AstroPHP\Internal\Generated;
final class C893 {
public static function f893($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 < $l1);
if ($t1) { break 1; }
$t2 = $l0 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = ($l2 === $l1);
if ($t4) { break 1; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l0 = ((unpack('V', $__astroPHP_M, $t5)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = ($l2 - $l1) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
C208::f208($l0);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l2;
$t6 = $l2;
if ($t6) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
