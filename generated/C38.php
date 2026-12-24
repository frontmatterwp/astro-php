<?php
namespace AstroPHP\Internal\Generated;
final class C38 {
public static function f38($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l1 = ($l4 + 60) & 0xFFFFFFFF;
$l5 = __mul32($l3, 60);
$l6 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l5;
$l4 = $l1;
do {
$l1 = $l6;
$t3 = $l1 + 36; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 255);
if ($t4) { break 1; }
C11::f11($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t5 = $l1 + 44; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) === 255);
if ($t6) { break 1; }
C11::f11($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
$l1 = ($l4 + 60) & 0xFFFFFFFF;
$l7 = ($l3 + 4294967236) & 0xFFFFFFFF;
$l5 = $l7;
$l6 = (($l3 === 60)) ? 0 : $l4;
$t7 = $l7;
if ($t7) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
