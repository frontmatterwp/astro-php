<?php
namespace AstroPHP\Internal\Generated;
final class C1573 {
public static function f1573($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$l1 = __mul32($l1, 52);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = ((unpack('V', $__astroPHP_M, $t3)[1]) + 40) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
do {
$l0 = $l0;
$t4 = (($l0 + 4) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 10);
if ($t5) { break 1; }
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = (($l2 + 8) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 2 > $__astroPHP_N) __oob($t8);
$t9 = (((int)(((((unpack('P', $__astroPHP_M, $t7)[1]) ^ 7598263559141028725) | (((ord($__astroPHP_M[$t8]) | (ord($__astroPHP_M[$t8 + 1]) << 8))) ^ 29795)) === 0))) === 0);
if ($t9) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l2 = ($l1 + 4294967244) & 0xFFFFFFFF;
$l1 = $l2;
$l0 = ($l0 + 52) & 0xFFFFFFFF;
$t10 = $l2;
if ($t10) { continue 1; }
break;
}
} while (false);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
