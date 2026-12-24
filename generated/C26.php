<?php
namespace AstroPHP\Internal\Generated;
final class C26 {
public static function f26($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$l3 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l3;
$l1 = $l1;
$l3 = $l1;
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 64);
if ($t4) { break 1; }
$t5 = (($l1 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = ((unpack('V', $__astroPHP_M, $t5)[1]) + 8) & 0xFFFFFFFF;
} while (false);
C10::f10($l0, $l3);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l3 = $l4;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t6 = $l4;
if ($t6) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
