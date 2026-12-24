<?php
namespace AstroPHP\Internal\Generated;
final class C560 {
public static function f560($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$l6 = $l5 & 255;
$t2 = ($l6 !== 166);
if ($t2) { break 1; }
$t3 = $l1 + 553; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (ord($__astroPHP_M[$t3])) & 1;
if ($t4) { break 2; }
} while (false);
$t5 = $l1 + 206; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l7 = ord($__astroPHP_M[$t5]);
$l8 = ($l6 + 4294967291) & 0xFFFFFFFF;
$t6 = ($l8 > 31);
if ($t6) { break 2; }
$t7 = ((((1 << ($l8 & 31)) & 0xFFFFFFFF) & 2684355073) === 0);
if ($t7) { break 2; }
break 3;
} while (false);
C559::f559(($l3 + 16) & 0xFFFFFFFF, $l1, $l4, $l2);
$t8 = $l3 + 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l7 = ord($__astroPHP_M[$t9]);
break 4;
} while (false);
do {
do {
do {
$t10 = ($l6 + 4294967200) & 0xFFFFFFFF;
if ($t10 === 0) { break 4; } elseif ($t10 === 1) { break 3; } elseif ($t10 === 2) { break 3; } elseif ($t10 === 3) { break 3; } elseif ($t10 === 4) { break 3; } elseif ($t10 === 5) { break 3; } elseif ($t10 === 6) { break 3; } elseif ($t10 === 7) { break 3; } elseif ($t10 === 8) { break 3; } elseif ($t10 === 9) { break 3; } elseif ($t10 === 10) { break 3; } elseif ($t10 === 11) { break 1; } elseif ($t10 === 12) { break 3; } elseif ($t10 === 13) { break 3; } elseif ($t10 === 14) { break 3; } elseif ($t10 === 15) { break 3; } elseif ($t10 === 16) { break 4; } elseif ($t10 === 17) { break 3; } elseif ($t10 === 18) { break 3; } elseif ($t10 === 19) { break 3; } elseif ($t10 === 20) { break 3; } elseif ($t10 === 21) { break 3; } elseif ($t10 === 22) { break 3; } elseif ($t10 === 23) { break 3; } elseif ($t10 === 24) { break 3; } elseif ($t10 === 25) { break 3; } elseif ($t10 === 26) { break 3; } elseif ($t10 === 27) { break 4; } else { break 2; }
} while (false);
$t11 = $l1 + 542; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ord($__astroPHP_M[$t11]);
if ($t12) { break 2; }
break 3;
} while (false);
$t13 = ($l6 === 147);
if ($t13) { break 2; }
} while (false);
C523::f523(($l3 + 24) & 0xFFFFFFFF, $l1, $l4);
$t14 = $l3 + 24; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l6 = ord($__astroPHP_M[$t14]);
$t15 = $l3 + 28; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l8 = unpack('V', $__astroPHP_M, $t15)[1];
break 2;
} while (false);
C526::f526(($l3 + 32) & 0xFFFFFFFF, $l1, $l4);
$t16 = $l3 + 32; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l6 = ord($__astroPHP_M[$t16]);
$t17 = $l3 + 36; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l8 = unpack('V', $__astroPHP_M, $t17)[1];
} while (false);
$t18 = $l3 + 40; $t19 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l3 + 44; $t21 = $l8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
do {
$t22 = (($l7 & 1) === 0);
if ($t22) { break 1; }
C533::f533(($l3 + 40) & 0xFFFFFFFF);
} while (false);
$t23 = $l3 + 44; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l3 + 40; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l7 = ord($__astroPHP_M[$t24]);
} while (false);
C565::f565(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l7, $l6, (int)((($l5 & 255) === 110)), $l2);
$t25 = $l3 + 8; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l1 = ord($__astroPHP_M[$t25]);
$t26 = $l3 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l0 + 4; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = $l1; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
