<?php
namespace AstroPHP\Internal\Generated;
final class C58 {
public static function f58($l0, $l1, $l2) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
$l4 = (($l1 >> (1 & 31)) + $l1) & 0xFFFFFFFF;
$t0 = ($l4 === 0);
if ($t0) { break 1; }
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l6 = (int)(($l5 < $l1));
$t1 = $l6;
if ($t1) { break 1; }
$l4 = ($l5 - $l1) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = ($l0 + (__mul32($l5, 20))) & 0xFFFFFFFF;
$t2 = $l4 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l11 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l0; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l12 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l4; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l13 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 8; $t10 = $l11; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l0 + 16; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l8 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l0 + 16; $t13 = $l7; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4; $t15 = $l12; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l4 + 8; $t17 = $l13; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l4 + 16; $t19 = $l8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l4 = 0;
} while (false);
do {
$l7 = $l4;
$l9 = ($l7 << (1 & 31)) & 0xFFFFFFFF;
$l4 = $l9 | 1;
$l8 = ($l6) ? $l5 : $l1;
$t20 = ($l4 >= $l8);
if ($t20) { break 1; }
$l4 = $l4;
$l6 = $l9;
$l7 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l4 = $l4;
do {
do {
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$t21 = ($l6 < $l8);
if ($t21) { break 1; }
$l6 = $l4;
break 2;
} while (false);
$l9 = ($l0 + (__mul32($l4, 20))) & 0xFFFFFFFF;
$t22 = $l9 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l6 = ($l0 + (__mul32($l6, 20))) & 0xFFFFFFFF;
$t23 = $l6 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l9 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l9 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l6 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l6 = unpack('V', $__astroPHP_M, $t25)[1];
$l6 = ($l4 + ((($l9 === $l6)) ? ((int)(((unpack('V', $__astroPHP_M, $t22)[1]) < (unpack('V', $__astroPHP_M, $t23)[1])))) : ((int)(($l9 < $l6))))) & 0xFFFFFFFF;
} while (false);
$l4 = ($l0 + (__mul32($l7, 20))) & 0xFFFFFFFF;
$t26 = $l4 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l7 = $l6;
$l6 = ($l0 + (__mul32($l7, 20))) & 0xFFFFFFFF;
$t27 = $l6 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l4 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l9 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l6 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l10 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = (((($l9 === $l10)) ? ((int)(((unpack('V', $__astroPHP_M, $t26)[1]) < (unpack('V', $__astroPHP_M, $t27)[1])))) : ((int)(($l9 < $l10)))) !== 1);
if ($t30) { break 2; }
C1778::f1778($l4, $l6, 5);
$l6 = ($l7 << (1 & 31)) & 0xFFFFFFFF;
$l9 = $l6 | 1;
$l4 = $l9;
$l6 = $l6;
$l7 = $l7;
$t31 = ($l9 < $l8);
if ($t31) { continue 1; }
break;
}
} while (false);
$l4 = $l5;
$t32 = $l5;
if ($t32) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
