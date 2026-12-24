<?php
namespace AstroPHP\Internal\Generated;
final class C540 {
public static function f540($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$l2 = 1;
do {
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) + 4294967274) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 2; } elseif ($t1 === 5) { break 2; } elseif ($t1 === 6) { break 2; } elseif ($t1 === 7) { break 2; } elseif ($t1 === 8) { break 2; } elseif ($t1 === 9) { break 2; } elseif ($t1 === 10) { break 2; } elseif ($t1 === 11) { break 2; } elseif ($t1 === 12) { break 2; } elseif ($t1 === 13) { break 2; } elseif ($t1 === 14) { break 2; } elseif ($t1 === 15) { break 2; } elseif ($t1 === 16) { break 2; } elseif ($t1 === 17) { break 1; } else { break 2; }
} while (false);
$t2 = $l0 + 72; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 24; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l0 + 64; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 16; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 44; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 206; if ($t11 < 0 || $t11 + 2 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 52; $t13 = (ord($__astroPHP_M[$t11]) | (ord($__astroPHP_M[$t11 + 1]) << 8)); if ($t12 < 0 || $t12 + 2 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255);
$t14 = $l0 + 36; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 48; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 160; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l1 + 36; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 32; $t21 = ($l2) ? 2147483649 : 2147483648; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C151::f151($l1, $l0);
C207::f207($l0, ($l1 + 16) & 0xFFFFFFFF);
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 9; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l2 = ((int)(((ord($__astroPHP_M[$t22])) === 22))) & ((ord($__astroPHP_M[$t23])) ^ 1);
break 2;
} while (false);
$l2 = 0;
} while (false);
$__astroPHP_G0 = ($l1 + 64) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
