<?php
namespace AstroPHP\Internal\Generated;
final class C361 {
public static function f361($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$s0 = 112;
return $s0;
} while (false);
$l2 = 112;
do {
do {
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) + 4294967251) & 0xFFFFFFFF;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 4; } elseif ($t4 === 2) { break 4; } elseif ($t4 === 3) { break 4; } elseif ($t4 === 4) { break 4; } elseif ($t4 === 5) { break 4; } elseif ($t4 === 6) { break 4; } elseif ($t4 === 7) { break 4; } elseif ($t4 === 8) { break 4; } elseif ($t4 === 9) { break 4; } elseif ($t4 === 10) { break 4; } elseif ($t4 === 11) { break 4; } elseif ($t4 === 12) { break 4; } elseif ($t4 === 13) { break 4; } elseif ($t4 === 14) { break 4; } elseif ($t4 === 15) { break 4; } elseif ($t4 === 16) { break 2; } else { break 4; }
} while (false);
do {
do {
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (__s32((__s8_32(ord($__astroPHP_M[$t5])))) > __s32(4294967295));
if ($t6) { break 1; }
$t7 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t8 = $l0 + 56; $t9 = ($l1 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
$t10 = $l0 + 73; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ord($__astroPHP_M[$t10]);
if ($t11) { break 2; }
$s0 = 113;
return $s0;
} while (false);
do {
$t12 = $l1; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = (__s32((__s8_32(ord($__astroPHP_M[$t12])))) > __s32(4294967295));
if ($t13) { break 1; }
$t14 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$s0 = 114;
return $s0;
} while (false);
$t15 = $l0 + 56; $t16 = ($l1 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$s0 = 114;
return $s0;
} while (false);
do {
$t17 = $l0 + 212; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = C1750::f1750(unpack('V', $__astroPHP_M, $t17)[1]);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$s0 = 113;
return $s0;
} while (false);
do {
$t20 = $l0 + 56; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l0 + 52; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l1 !== (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
$s0 = 113;
return $s0;
} while (false);
$l2 = 113;
$t23 = $l1; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ((ord($__astroPHP_M[$t23])) !== 62);
if ($t24) { break 1; }
$t25 = $l0 + 56; $t26 = ($l1 + 1) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
do {
$t27 = $l0 + 212; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = C1748::f1748(unpack('V', $__astroPHP_M, $t27)[1]);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$t30 = $l0 + 64; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l1 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = C821::f821($l1, ($l1 + 3) & 0xFFFFFFFF);
$l2 = $t31;
do {
$t32 = $l0 + 172; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l1 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l0 + 164; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ($l1 !== (unpack('V', $__astroPHP_M, $t33)[1]));
if ($t34) { break 1; }
C201::f201(($l0 + 164) & 0xFFFFFFFF);
} while (false);
$t35 = $l0 + 168; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = (((unpack('V', $__astroPHP_M, $t35)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t37 = $l2; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 172; $t39 = ($l1 + 1) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
$l2 = 255;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
