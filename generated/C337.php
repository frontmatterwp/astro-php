<?php
namespace AstroPHP\Internal\Generated;
final class C337 {
public static function f337($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l1 === $l2);
if ($t2) { break 1; }
$l3 = 107;
do {
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) + 4294967263) & 0xFFFFFFFF;
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 5; } elseif ($t4 === 2) { break 5; } elseif ($t4 === 3) { break 5; } elseif ($t4 === 4) { break 5; } elseif ($t4 === 5) { break 5; } elseif ($t4 === 6) { break 5; } elseif ($t4 === 7) { break 5; } elseif ($t4 === 8) { break 5; } elseif ($t4 === 9) { break 5; } elseif ($t4 === 10) { break 5; } elseif ($t4 === 11) { break 5; } elseif ($t4 === 12) { break 5; } elseif ($t4 === 13) { break 5; } elseif ($t4 === 14) { break 5; } elseif ($t4 === 15) { break 5; } elseif ($t4 === 16) { break 5; } elseif ($t4 === 17) { break 5; } elseif ($t4 === 18) { break 5; } elseif ($t4 === 19) { break 5; } elseif ($t4 === 20) { break 5; } elseif ($t4 === 21) { break 5; } elseif ($t4 === 22) { break 5; } elseif ($t4 === 23) { break 5; } elseif ($t4 === 24) { break 5; } elseif ($t4 === 25) { break 5; } elseif ($t4 === 26) { break 5; } elseif ($t4 === 27) { break 1; } elseif ($t4 === 28) { break 2; } else { break 5; }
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
do {
$t10 = $l0 + 56; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l0 + 52; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l1 !== (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$s0 = 135;
return $s0;
} while (false);
$l3 = 135;
$t13 = $l1; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) !== 61);
if ($t14) { break 4; }
$t15 = $l0 + 56; $t16 = ($l1 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$s0 = 136;
return $s0;
} while (false);
do {
$t17 = $l1; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (__s32((__s8_32(ord($__astroPHP_M[$t17])))) > __s32(4294967295));
if ($t18) { break 1; }
$t19 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$s0 = 111;
return $s0;
} while (false);
$t20 = $l0 + 56; $t21 = ($l1 + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$s0 = 111;
return $s0;
} while (false);
$t22 = C1770::f1770($l1, ($l2 - $l1) & 0xFFFFFFFF, 1079680, 3);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$t24 = $l0 + 212; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = C1749::f1749(unpack('V', $__astroPHP_M, $t24)[1]);
$t26 = $t25;
if ($t26) { break 1; }
do {
$t27 = $l0 + 212; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = C1750::f1750(unpack('V', $__astroPHP_M, $t27)[1]);
$t29 = $t28;
if ($t29) { break 1; }
C823::f823($l0, 4);
$s0 = 255;
return $s0;
} while (false);
$l3 = 107;
$t30 = $l0 + 73; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = ((ord($__astroPHP_M[$t30])) !== 1);
if ($t31) { break 2; }
$t32 = $l0 + 64; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l1 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = C821::f821($l1, ($l1 + 4) & 0xFFFFFFFF);
$l3 = $t33;
do {
$t34 = $l0 + 160; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l1 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l0 + 152; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l1 !== (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t37 = $l0 + 156; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = (((unpack('V', $__astroPHP_M, $t37)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t39 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 160; $t41 = ($l1 + 1) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$s0 = 255;
return $s0;
} while (false);
$l3 = 107;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
