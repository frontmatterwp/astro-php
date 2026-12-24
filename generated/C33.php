<?php
namespace AstroPHP\Internal\Generated;
final class C33 {
public static function f33($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 64);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 2; }
$l3 = __mul32($l1, 36);
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$l4 = ($l1 + 36) & 0xFFFFFFFF;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l1;
$l6 = $l3;
$l1 = $l4;
C42::f42($l0, ($l1 + 4294967268) & 0xFFFFFFFF);
do {
$t6 = (($l1 + 4294967276) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l3 === 0);
if ($t7) { break 1; }
C11::f11($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t8 = $l5 + 20; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) === 255);
if ($t9) { break 1; }
C10::f10($l0, ($l5 + 20) & 0xFFFFFFFF);
} while (false);
$l5 = ($l6 + 4294967260) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = ($l1 + 36) & 0xFFFFFFFF;
$l1 = (($l6 === 36)) ? 0 : $l1;
$t10 = $l5;
if ($t10) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C10::f10($l0, $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
