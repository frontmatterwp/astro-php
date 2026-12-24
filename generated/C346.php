<?php
namespace AstroPHP\Internal\Generated;
final class C346 {
public static function f346($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
C332::f332(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l0 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l0 !== 1);
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 102);
if ($t4) { break 1; }
$l3 = 23;
break 2;
} while (false);
do {
$t5 = ($l0 !== 9);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = (($l2 + 8) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = (((int)(((((unpack('P', $__astroPHP_M, $t6)[1]) ^ 8026931236590351214) | ((ord($__astroPHP_M[$t7])) ^ 102)) === 0))) === 0);
if ($t8) { break 1; }
$l3 = 26;
break 2;
} while (false);
do {
$t9 = ($l0 !== 1);
if ($t9) { break 1; }
$t10 = $l2; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) !== 110);
if ($t11) { break 1; }
$l3 = 25;
break 2;
} while (false);
do {
$t12 = ($l0 !== 9);
if ($t12) { break 1; }
$t13 = $l2; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = (($l2 + 8) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = (((int)(((((unpack('P', $__astroPHP_M, $t13)[1]) ^ 8389754676365258861) | ((ord($__astroPHP_M[$t14])) ^ 115)) === 0))) === 0);
if ($t15) { break 1; }
$l3 = 80;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t16 = ($l0 + 4294967292) & 0xFFFFFFFF;
if ($t16 === 0) { break 2; } elseif ($t16 === 1) { break 1; } elseif ($t16 === 2) { break 4; } elseif ($t16 === 3) { break 4; } elseif ($t16 === 4) { break 3; } else { break 4; }
} while (false);
$t17 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (($l2 + 4) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l3 = ((unpack('V', $__astroPHP_M, $t17)[1]) ^ 1919905901) | ((ord($__astroPHP_M[$t18])) ^ 116);
$l4 = ($l3) ? 4 : 24;
$t19 = $l3;
if ($t19) { break 4; }
$l3 = $l4;
break 6;
} while (false);
do {
$t20 = C1937::f1937($l2, 1079368, $l0);
$t21 = $t20;
if ($t21) { break 1; }
$l3 = 57;
break 6;
} while (false);
$t22 = ($l0 !== 8);
if ($t22) { break 2; }
} while (false);
do {
$t23 = C1937::f1937($l2, 1079372, $l0);
$t24 = $t23;
if ($t24) { break 1; }
$l3 = 81;
break 5;
} while (false);
$t25 = C1937::f1937($l2, 1079380, $l0);
$l4 = $t25;
$l3 = ($l4) ? 4 : 58;
do {
$t26 = ($l0 === 1);
if ($t26) { break 1; }
$l3 = $l3;
break 5;
} while (false);
$l3 = $l3;
$t27 = $l4;
if ($t27) { break 3; }
break 4;
} while (false);
$t28 = ($l0 === 1);
if ($t28) { break 2; }
$l3 = 4;
break 3;
} while (false);
$l3 = $l4;
$t29 = ($l0 !== 1);
if ($t29) { break 2; }
} while (false);
$t30 = C1937::f1937($l2, 1079276, $l0);
$l3 = ($t30) ? 4 : 59;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
