<?php
namespace AstroPHP\Internal\Generated;
final class C15 {
public static function f15($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = C1586::f1586($l1);
do {
$t1 = $l1 + 36; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l4 === 0);
if ($t2) { break 1; }
C1615::f1615(($l3 + 24) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$t3 = $l3 + 28; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l5 === 0);
if ($t4) { break 1; }
$t5 = $l3 + 24; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$l4 = ($l6 + 60) & 0xFFFFFFFF;
$l7 = __mul32($l5, 60);
$l8 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l7;
$l6 = $l4;
do {
$l4 = $l8;
$t6 = $l4 + 36; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) === 255);
if ($t7) { break 1; }
C11::f11($l0, ($l4 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t8 = $l4 + 44; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) === 255);
if ($t9) { break 1; }
C11::f11($l0, ($l4 + 44) & 0xFFFFFFFF);
} while (false);
$l4 = ($l6 + 60) & 0xFFFFFFFF;
$l9 = ($l5 + 4294967236) & 0xFFFFFFFF;
$l7 = $l9;
$l8 = (($l5 === 60)) ? 0 : $l6;
$t10 = $l9;
if ($t10) { continue 1; }
break;
}
} while (false);
do {
$t11 = $l1 + 40; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l4 === 0);
if ($t12) { break 1; }
$t13 = $l4 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l4 === 0);
if ($t14) { break 1; }
C11::f11($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t15 = $l1 + 44; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
C21::f21($l0, ($l4 + 8) & 0xFFFFFFFF);
do {
$t16 = $l4 + 24; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l4 === 0);
if ($t17) { break 1; }
C22::f22($l0, $l4);
} while (false);
do {
$t18 = $l1 + 48; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l4 === 0);
if ($t19) { break 1; }
C11::f11($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t20 = $l1 + 52; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l4 === 0);
if ($t21) { break 1; }
C1615::f1615(($l3 + 16) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
C1615::f1615(($l3 + 8) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t22 = $l3 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l4 === 0);
if ($t23) { break 1; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l5 = unpack('V', $__astroPHP_M, $t24)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C13::f13($l0, $l5);
$l6 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l6;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t25 = $l6;
if ($t25) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
