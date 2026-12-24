<?php
namespace AstroPHP\Internal\Generated;
final class C1025 {
public static function f1025($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
C1012::f1012(($l2 + 4) & 0xFFFFFFFF, $l0, 10);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$l6 = ($l4 + $l5) & 0xFFFFFFFF;
$l0 = 0;
do {
do {
do {
$l7 = $l5 >> (1 & 31);
$t3 = $l7;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 2; } else { break 1; }
} while (false);
$l8 = $l7 & 2147483646;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l7;
$l10 = ($l4 + $l9) & 0xFFFFFFFF;
$t4 = $l10; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l11 = ord($__astroPHP_M[$t4]);
$l0 = $l0;
$l7 = ($l4 + $l0) & 0xFFFFFFFF;
$t5 = $l7; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = $l10; $t7 = ord($__astroPHP_M[$t5]); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l7; $t9 = $l11; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$l10 = ($l6 + ($l0 ^ 4294967294)) & 0xFFFFFFFF;
$t10 = $l10; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l11 = ord($__astroPHP_M[$t10]);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t11 = $l7; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = $l10; $t13 = ord($__astroPHP_M[$t11]); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
$t14 = $l7; $t15 = $l11; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$l7 = ($l9 + 4294967294) & 0xFFFFFFFF;
$l9 = ($l0 + 2) & 0xFFFFFFFF;
$l0 = $l9;
$t16 = ($l8 !== $l9);
if ($t16) { continue 1; }
break;
}
$l0 = $l9;
$t17 = (($l5 & 2) === 0);
if ($t17) { break 2; }
} while (false);
$l0 = $l0;
$l7 = ($l4 + $l0) & 0xFFFFFFFF;
$t18 = $l7; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l9 = ord($__astroPHP_M[$t18]);
$l0 = ($l6 + ($l0 ^ 4294967295)) & 0xFFFFFFFF;
$t19 = $l0; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = $l7; $t21 = ord($__astroPHP_M[$t19]); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$t22 = $l0; $t23 = $l9; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
} while (false);
$t24 = $l2 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l0 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = C1887::f1887($l1, (int)((($l3 & 255) !== 0)), 1, 0, $l4, $l5);
$l7 = $t25;
do {
$t26 = ($l0 === 0);
if ($t26) { break 1; }
C84::f84($l4, $l0, 1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l7;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
