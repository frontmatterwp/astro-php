<?php
namespace AstroPHP\Internal\Generated;
final class C1057 {
public static function f1057($l0, $l1) {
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
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l5 = ($l4 + (__mul32($l3, 36))) & 0xFFFFFFFF;
$l1 = ($l4 + 36) & 0xFFFFFFFF;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l1;
do {
$l7 = $l4;
$t3 = $l7; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l1 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l7);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l7; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
do {
$t11 = $l7 + 8; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) === 255);
if ($t12) { break 1; }
C1029::f1029($l0, ($l7 + 8) & 0xFFFFFFFF);
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l7 + 16) & 0xFFFFFFFF);
do {
$t13 = $l2 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l1 === 0);
if ($t14) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1036::f1036($l0, $l4);
$l3 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l3;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t16 = $l3;
if ($t16) { continue 1; }
break;
}
} while (false);
do {
$t17 = $l7 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l1 === 0);
if ($t18) { break 1; }
do {
$t19 = $l0 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t19)[1])) & 0xFFFFFFFF;
$t20 = $l0 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l1 < (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
C1028::f1028($l0, ($l7 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t22 = $l0 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l7 + 4; $t24 = ((unpack('V', $__astroPHP_M, $t22)[1]) + $l1) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
} while (false);
$l1 = ($l6 + ((($l6 === $l5)) ? 0 : 36)) & 0xFFFFFFFF;
$l4 = $l6;
$t25 = ($l6 !== $l5);
if ($t25) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
