<?php
namespace AstroPHP\Internal\Generated;
final class C1586 {
public static function f1586($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 52; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
$l1 = __mul32($l1, 52);
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l0 = ((unpack('V', $__astroPHP_M, $t5)[1]) + 40) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
do {
$l0 = $l0;
$t6 = (($l0 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== 10);
if ($t7) { break 1; }
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = (($l2 + 8) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$t11 = (((int)(((((unpack('P', $__astroPHP_M, $t9)[1]) ^ 7598263559141028725) | (((ord($__astroPHP_M[$t10]) | (ord($__astroPHP_M[$t10 + 1]) << 8))) ^ 29795)) === 0))) === 0);
if ($t11) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l2 = ($l1 + 4294967244) & 0xFFFFFFFF;
$l1 = $l2;
$l0 = ($l0 + 52) & 0xFFFFFFFF;
$t12 = $l2;
if ($t12) { continue 1; }
break;
}
} while (false);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
