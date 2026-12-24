<?php
namespace AstroPHP\Internal\Generated;
final class C105 {
public static function f105($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
do {
do {
do {
do {
$l0 = $l0;
$t3 = $l0; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ord($__astroPHP_M[$t3]);
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 4; } elseif ($t4 === 2) { break 4; } elseif ($t4 === 3) { break 2; } elseif ($t4 === 4) { break 3; } else { break 1; }
} while (false);
do {
do {
$t5 = (($l0 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 36; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 28; $t10 = 1; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l1 + 20; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 12; $t14 = 1; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = (($l0 + 12) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 44; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = (($l0 + 8) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 40; $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 24; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 2;
} while (false);
$t23 = $l1 + 44; $t24 = 0; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 28; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 12; $t28 = 0; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
} while (false);
C103::f103(($l1 + 12) & 0xFFFFFFFF);
break 3;
} while (false);
$t29 = (($l0 + 4) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l3 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l3 === 0);
if ($t30) { break 2; }
$t31 = (($l0 + 8) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
C84::f84(unpack('V', $__astroPHP_M, $t31)[1], $l3, 1);
break 2;
} while (false);
$l3 = ($l0 + 4) & 0xFFFFFFFF;
C105::f105($l3);
$t32 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l3 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l3 === 0);
if ($t33) { break 1; }
$t34 = (($l0 + 8) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
C84::f84(unpack('V', $__astroPHP_M, $t34)[1], __mul32($l3, 24), 8);
} while (false);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l3 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l3;
$t35 = $l3;
if ($t35) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l1 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
