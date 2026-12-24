<?php
namespace AstroPHP\Internal\Generated;
final class C1043 {
public static function f1043($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = $l2;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 4; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 4; } elseif ($t1 === 10) { break 4; } elseif ($t1 === 11) { break 4; } elseif ($t1 === 12) { break 4; } elseif ($t1 === 13) { break 4; } elseif ($t1 === 14) { break 4; } elseif ($t1 === 15) { break 4; } elseif ($t1 === 16) { break 4; } elseif ($t1 === 17) { break 4; } elseif ($t1 === 18) { break 4; } elseif ($t1 === 19) { break 4; } elseif ($t1 === 20) { break 4; } elseif ($t1 === 21) { break 4; } elseif ($t1 === 22) { break 4; } elseif ($t1 === 23) { break 4; } elseif ($t1 === 24) { break 4; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 4; } elseif ($t1 === 27) { break 4; } elseif ($t1 === 28) { break 4; } elseif ($t1 === 29) { break 4; } elseif ($t1 === 30) { break 4; } elseif ($t1 === 31) { break 4; } elseif ($t1 === 32) { break 4; } elseif ($t1 === 33) { break 4; } elseif ($t1 === 34) { break 4; } elseif ($t1 === 35) { break 4; } elseif ($t1 === 36) { break 4; } elseif ($t1 === 37) { break 4; } elseif ($t1 === 38) { break 1; } elseif ($t1 === 39) { break 1; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 1; } elseif ($t1 === 49) { break 1; } elseif ($t1 === 50) { break 1; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 2; } elseif ($t1 === 65) { break 3; } else { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l3 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l3) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l1 + 8) & 0xFFFFFFFF);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l3 === 0);
if ($t12) { break 3; }
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l3 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 4; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l3) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
return;
} while (false);
do {
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l3 === 0);
if ($t21) { break 1; }
do {
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t22)[1])) & 0xFFFFFFFF;
$t23 = $l0 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l3 < (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t25 = $l0 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1; $t27 = ((unpack('V', $__astroPHP_M, $t25)[1]) + $l3) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l1 + 8) & 0xFFFFFFFF);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l3 === 0);
if ($t29) { break 2; }
do {
$t30 = $l0 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t30)[1])) & 0xFFFFFFFF;
$t31 = $l0 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l3 < (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t33 = $l0 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 4; $t35 = ((unpack('V', $__astroPHP_M, $t33)[1]) + $l3) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
return;
} while (false);
$l3 = 0;
do {
do {
$t36 = $l2;
if ($t36 === 0) { break 1; } elseif ($t36 === 1) { break 1; } elseif ($t36 === 2) { break 1; } elseif ($t36 === 3) { break 1; } elseif ($t36 === 4) { break 1; } elseif ($t36 === 5) { break 1; } elseif ($t36 === 6) { break 1; } elseif ($t36 === 7) { break 1; } elseif ($t36 === 8) { break 1; } elseif ($t36 === 9) { break 1; } elseif ($t36 === 10) { break 1; } elseif ($t36 === 11) { break 1; } elseif ($t36 === 12) { break 1; } elseif ($t36 === 13) { break 1; } elseif ($t36 === 14) { break 1; } elseif ($t36 === 15) { break 1; } elseif ($t36 === 16) { break 1; } elseif ($t36 === 17) { break 1; } elseif ($t36 === 18) { break 1; } elseif ($t36 === 19) { break 1; } elseif ($t36 === 20) { break 1; } elseif ($t36 === 21) { break 1; } elseif ($t36 === 22) { break 1; } elseif ($t36 === 23) { break 1; } elseif ($t36 === 24) { break 1; } elseif ($t36 === 25) { break 2; } elseif ($t36 === 26) { break 1; } elseif ($t36 === 27) { break 1; } elseif ($t36 === 28) { break 1; } elseif ($t36 === 29) { break 1; } elseif ($t36 === 30) { break 1; } elseif ($t36 === 31) { break 1; } elseif ($t36 === 32) { break 1; } elseif ($t36 === 33) { break 1; } elseif ($t36 === 34) { break 1; } elseif ($t36 === 35) { break 1; } elseif ($t36 === 36) { break 1; } elseif ($t36 === 37) { break 1; } else { break 2; }
} while (false);
$l3 = $l1;
} while (false);
$l1 = $l3;
$t37 = ($l1 === 0);
if ($t37) { break 2; }
C1031::f1031($l0, $l1);
} while (false);
return;
} while (false);
C1902::f1902(1110924);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
