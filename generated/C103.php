<?php
namespace AstroPHP\Internal\Generated;
final class C103 {
public static function f103($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
C99::f99($l1, $l0);
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 12; $t4 = ($l2 + (__mul32($l3, 24))) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
$l2 = ($l2 + (__mul32($l3, 12))) & 0xFFFFFFFF;
$t5 = $l2 + 268; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 1; }
$t7 = (($l2 + 268) & 0xFFFFFFFF) + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
C84::f84(unpack('V', $__astroPHP_M, $t7)[1], $l3, 1);
} while (false);
C104::f104(($l1 + 12) & 0xFFFFFFFF);
C99::f99($l1, $l0);
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$l2 = $l3;
$t9 = $l3;
if ($t9) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
