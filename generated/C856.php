<?php
namespace AstroPHP\Internal\Generated;
final class C856 {
public static function f856($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 8; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
C208::f208($l0);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l2;
$t5 = $l2;
if ($t5) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
