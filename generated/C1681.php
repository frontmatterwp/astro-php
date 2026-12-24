<?php
namespace AstroPHP\Internal\Generated;
final class C1681 {
public static function f1681($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l4 < $l5);
if ($t3) { break 1; }
$l10 = 0;
$l6 = 1;
break 2;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = ((((($l4 << (4 & 31)) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l11 = 0;
$l7 = $l4;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l7;
$l12 = $l10;
$l10 = $l11;
$l6 = $l6;
$t5 = (($l6 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = (((($l7 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t6) { break 3; }
$l7 = ($l7 + 4294967248) & 0xFFFFFFFF;
$t7 = ($l7 > 9);
if ($t7) { break 3; }
C1942::f1942($l2, $l10, 0, 10, 0);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l9 = (int)(((unpack('P', $__astroPHP_M, $t8)[1]) !== 0));
$t9 = $l9;
if ($t9) { break 2; }
$t10 = $l2; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l10 = ($l9) ? $l12 : (unpack('P', $__astroPHP_M, $t10)[1]);
$l12 = __add64($l10, $l7);
$t11 = __ltu64($l12, $l10);
if ($t11) { break 2; }
$t12 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 24; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t15 = $l1 + 20; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$l11 = $l12;
$l10 = $l10;
$l7 = $l8;
$t17 = ($l8 < $l5);
if ($t17) { continue 1; }
break;
}
$l10 = $l12;
$l6 = $l5;
break 3;
} while (false);
$t18 = $l1 + 56; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l6 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 24; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = C1663::f1663(($l6 + $l3) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroPHP_M, $t19)[1])) & 0xFFFFFFFF, 1117058, 7);
$l6 = $t20;
$t21 = $l0; $t22 = 2; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l0 + 8; $t24 = $l6; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
break 4;
} while (false);
$l10 = $l10;
$l6 = $l8;
} while (false);
$l10 = $l10;
$l6 = (int)(($l6 === $l4));
} while (false);
$l10 = $l10;
do {
$t25 = ($l6 === 0);
if ($t25) { break 1; }
$t26 = $l1 + 24; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ((unpack('V', $__astroPHP_M, $t26)[1]) !== $l3);
if ($t27) { break 1; }
$t28 = $l0; $t29 = 0; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
break 2;
} while (false);
$t30 = $l0 + 8; $t31 = $l10; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l0; $t33 = 1; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
