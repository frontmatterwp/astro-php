<?php
namespace AstroPHP\Internal\Generated;
final class C788 {
public static function f788($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = ((($l2 + 4294967207) & 0xFFFFFFFF) >= 3);
if ($t1) { break 1; }
$l0 = 1;
break 2;
} while (false);
do {
$t2 = ((($l2 + 4294967136) & 0xFFFFFFFF) >= 2);
if ($t2) { break 1; }
$l0 = 1;
break 2;
} while (false);
do {
$t3 = (((($l2 + 107) & 0xFFFFFFFF) & 255) >= 11);
if ($t3) { break 1; }
$l0 = 1;
break 2;
} while (false);
do {
$t4 = (($l2 & 254) !== 162);
if ($t4) { break 1; }
$l0 = 1;
break 2;
} while (false);
do {
do {
$t5 = ($l2 > 31);
if ($t5) { break 1; }
$t6 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 2822767104;
if ($t6) { break 2; }
$t7 = ($l2 !== 24);
if ($t7) { break 1; }
$t8 = $l0 + 72; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 24; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l0 + 64; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 16; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l0 + 56; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 44; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 206; if ($t17 < 0 || $t17 + 2 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 52; $t19 = (ord($__astroPHP_M[$t17]) | (ord($__astroPHP_M[$t17 + 1]) << 8)); if ($t18 < 0 || $t18 + 2 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255);
$t20 = $l0 + 36; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 48; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 160; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l2 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 36; $t25 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 32; $t27 = ($l2) ? 2147483649 : 2147483648; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C151::f151($l1, $l0);
C207::f207($l0, ($l1 + 16) & 0xFFFFFFFF);
$t28 = $l1 + 8; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l0 = (((ord($__astroPHP_M[$t28])) + 4294967195) & 0xFFFFFFFF) & 255;
$l0 = ((int)(($l0 < 10))) & (577 >> ($l0 & 31));
break 3;
} while (false);
$l0 = 0;
$t29 = ($l2 + 4294967188) & 0xFFFFFFFF;
if ($t29 === 0) { break 1; } elseif ($t29 === 1) { break 1; } elseif ($t29 === 2) { break 1; } elseif ($t29 === 3) { break 2; } elseif ($t29 === 4) { break 2; } elseif ($t29 === 5) { break 2; } elseif ($t29 === 6) { break 2; } elseif ($t29 === 7) { break 2; } elseif ($t29 === 8) { break 2; } elseif ($t29 === 9) { break 2; } elseif ($t29 === 10) { break 2; } elseif ($t29 === 11) { break 2; } elseif ($t29 === 12) { break 2; } elseif ($t29 === 13) { break 2; } elseif ($t29 === 14) { break 2; } elseif ($t29 === 15) { break 2; } elseif ($t29 === 16) { break 2; } elseif ($t29 === 17) { break 2; } elseif ($t29 === 18) { break 2; } elseif ($t29 === 19) { break 2; } elseif ($t29 === 20) { break 2; } elseif ($t29 === 21) { break 2; } elseif ($t29 === 22) { break 2; } elseif ($t29 === 23) { break 2; } elseif ($t29 === 24) { break 2; } elseif ($t29 === 25) { break 2; } elseif ($t29 === 26) { break 2; } elseif ($t29 === 27) { break 2; } elseif ($t29 === 28) { break 2; } elseif ($t29 === 29) { break 2; } elseif ($t29 === 30) { break 2; } elseif ($t29 === 31) { break 2; } elseif ($t29 === 32) { break 2; } elseif ($t29 === 33) { break 1; } elseif ($t29 === 34) { break 1; } else { break 2; }
} while (false);
$l0 = 1;
} while (false);
$__astroPHP_G0 = ($l1 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
