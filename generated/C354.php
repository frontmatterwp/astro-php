<?php
namespace AstroPHP\Internal\Generated;
final class C354 {
public static function f354($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
C332::f332(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 + 4294967294) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 2; } else { break 3; }
} while (false);
$t3 = $l0; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8))) !== 29797);
if ($t4) { break 2; }
$l0 = 44;
break 3;
} while (false);
$t5 = C1937::f1937($l0, 1079452, $l2);
$t6 = $t5;
if ($t6) { break 1; }
$l0 = 29;
break 2;
} while (false);
do {
$t7 = ($l2 !== 5);
if ($t7) { break 1; }
do {
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = ($l0 + 4) & 0xFFFFFFFF;
$t9 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) ^ 1668573559) | ((ord($__astroPHP_M[$t9])) ^ 104);
if ($t10) { break 1; }
$l0 = 30;
break 3;
} while (false);
do {
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l3; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t11)[1]) ^ 1769234804) | ((ord($__astroPHP_M[$t12])) ^ 99);
if ($t13) { break 1; }
$l0 = 87;
break 3;
} while (false);
do {
$t14 = $l0; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = ($l0 + 4) & 0xFFFFFFFF;
$t15 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t14)[1]) ^ 1868721529) | ((ord($__astroPHP_M[$t15])) ^ 108);
if ($t16) { break 1; }
$l0 = 71;
break 3;
} while (false);
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l3; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ((unpack('V', $__astroPHP_M, $t17)[1]) ^ 1852404340) | ((ord($__astroPHP_M[$t18])) ^ 103);
if ($t19) { break 1; }
$l0 = 70;
break 2;
} while (false);
do {
$t20 = ($l2 !== 8);
if ($t20) { break 1; }
$t21 = $l0; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l0 = (((unpack('P', $__astroPHP_M, $t21)[1]) === 8315168175753360481)) ? 69 : 4;
break 2;
} while (false);
do {
$t22 = ($l2 === 5);
if ($t22) { break 1; }
$l0 = 4;
break 2;
} while (false);
$t23 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = (($l0 + 4) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l0 = (((unpack('V', $__astroPHP_M, $t23)[1]) ^ 1668445551) | ((ord($__astroPHP_M[$t24])) ^ 101)) ? 4 : 47;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
