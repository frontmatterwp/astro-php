<?php
namespace AstroPHP\Internal\Generated;
final class C373 {
public static function f373($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (__s32((__s8_32(ord($__astroPHP_M[$t3])))) > __s32(4294967295));
if ($t4) { break 2; }
$t5 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 3;
} while (false);
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l0 + 56; $t7 = ($l1 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 52; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l1 !== $l2);
if ($t10) { break 1; }
$s0 = 126;
return $s0;
} while (false);
$l3 = 126;
do {
do {
do {
do {
do {
$t11 = $l1; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) + 4294967250) & 0xFFFFFFFF;
if ($t12 === 0) { break 2; } elseif ($t12 === 1) { break 4; } elseif ($t12 === 2) { break 4; } elseif ($t12 === 3) { break 4; } elseif ($t12 === 4) { break 4; } elseif ($t12 === 5) { break 4; } elseif ($t12 === 6) { break 4; } elseif ($t12 === 7) { break 4; } elseif ($t12 === 8) { break 4; } elseif ($t12 === 9) { break 4; } elseif ($t12 === 10) { break 4; } elseif ($t12 === 11) { break 4; } elseif ($t12 === 12) { break 4; } elseif ($t12 === 13) { break 4; } elseif ($t12 === 14) { break 4; } elseif ($t12 === 15) { break 4; } elseif ($t12 === 16) { break 4; } elseif ($t12 === 17) { break 1; } else { break 4; }
} while (false);
do {
do {
$t13 = $l1; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = (__s32((__s8_32(ord($__astroPHP_M[$t13])))) > __s32(4294967295));
if ($t14) { break 1; }
$t15 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t16 = $l0 + 56; $t17 = ($l1 + 1) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
$t18 = $l0 + 56; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l1 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l0 + 52; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l1 !== (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 2; }
$s0 = 127;
return $s0;
} while (false);
do {
$t21 = ((($l2 - $l1) & 0xFFFFFFFF) < 2);
if ($t21) { break 1; }
$l3 = 126;
$t22 = $l1 + 1; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = (((((ord($__astroPHP_M[$t22])) + 4294967238) & 0xFFFFFFFF) & 255) >= 246);
if ($t23) { break 3; }
} while (false);
$t24 = $l1; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = (__s32((__s8_32(ord($__astroPHP_M[$t24])))) > __s32(4294967295));
if ($t25) { break 3; }
$t26 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$s0 = 129;
return $s0;
} while (false);
$l3 = 127;
$t27 = $l1; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) !== 61);
if ($t28) { break 1; }
do {
$t29 = $l1; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = (__s32((__s8_32(ord($__astroPHP_M[$t29])))) > __s32(4294967295));
if ($t30) { break 1; }
$t31 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$s0 = 128;
return $s0;
} while (false);
$t32 = $l0 + 56; $t33 = ($l1 + 1) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l3 = 128;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
$t34 = $l0 + 56; $t35 = ($l1 + 1) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
return 129;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
