<?php
namespace AstroPHP\Internal\Generated;
final class C23 {
public static function f23($l0, $l1) {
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
$l8 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C14::f14($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$l3 = __mul32($l3, 60);
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$l5 = ($l4 + 60) & 0xFFFFFFFF;
$l6 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l5;
$l7 = $l3;
do {
$l3 = $l6;
$t5 = $l3 + 36; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) === 255);
if ($t6) { break 1; }
C11::f11($l0, ($l3 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t7 = $l3 + 44; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) === 255);
if ($t8) { break 1; }
C11::f11($l0, ($l3 + 44) & 0xFFFFFFFF);
} while (false);
$l8 = ($l7 + 4294967236) & 0xFFFFFFFF;
$l3 = $l8;
$l5 = ($l4 + 60) & 0xFFFFFFFF;
$l6 = (($l7 === 60)) ? 0 : $l4;
$t9 = $l8;
if ($t9) { continue 1; }
break;
}
} while (false);
do {
$t10 = $l1 + 20; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l3 === 0);
if ($t11) { break 1; }
$t12 = $l3 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l3 === 0);
if ($t13) { break 1; }
C11::f11($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t14 = $l1 + 24; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
C21::f21($l0, ($l3 + 8) & 0xFFFFFFFF);
do {
$t15 = $l3 + 24; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l3 === 0);
if ($t16) { break 1; }
C22::f22($l0, $l3);
} while (false);
do {
$t17 = $l1 + 28; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l3 === 0);
if ($t18) { break 1; }
C11::f11($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
