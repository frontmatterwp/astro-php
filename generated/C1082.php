<?php
namespace AstroPHP\Internal\Generated;
final class C1082 {
public static function f1082($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$l3 = (int)(($l2 < 40));
$t1 = $l3;
if ($t1) { break 1; }
do {
do {
do {
$t2 = ($l2 + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 4; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 1; } elseif ($t2 === 4) { break 1; } elseif ($t2 === 5) { break 1; } elseif ($t2 === 6) { break 1; } elseif ($t2 === 7) { break 1; } elseif ($t2 === 8) { break 1; } elseif ($t2 === 9) { break 1; } elseif ($t2 === 10) { break 1; } elseif ($t2 === 11) { break 1; } elseif ($t2 === 12) { break 1; } elseif ($t2 === 13) { break 1; } elseif ($t2 === 14) { break 1; } elseif ($t2 === 15) { break 1; } elseif ($t2 === 16) { break 2; } elseif ($t2 === 17) { break 3; } else { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l3 === 0);
if ($t5) { break 1; }
do {
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t6)[1])) & 0xFFFFFFFF;
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l3 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t9 = $l0 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l1; $t11 = ((unpack('V', $__astroPHP_M, $t9)[1]) + $l3) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l3 === 0);
if ($t13) { break 3; }
do {
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l3 < (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 4; $t19 = ((unpack('V', $__astroPHP_M, $t17)[1]) + $l3) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
return;
} while (false);
do {
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l3 === 0);
if ($t22) { break 1; }
do {
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t23)[1])) & 0xFFFFFFFF;
$t24 = $l0 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l3 < (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t26 = $l0 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l1; $t28 = ((unpack('V', $__astroPHP_M, $t26)[1]) + $l3) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
} while (false);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l3 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l3 === 0);
if ($t30) { break 2; }
do {
$t31 = $l0 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t31)[1])) & 0xFFFFFFFF;
$t32 = $l0 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ($l3 < (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t34 = $l0 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 4; $t36 = ((unpack('V', $__astroPHP_M, $t34)[1]) + $l3) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
return;
} while (false);
do {
do {
$t37 = $l3;
if ($t37) { break 1; }
$t38 = ((($l2 + 4294967248) & 0xFFFFFFFF) <= 2);
if ($t38) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = $l1;
} while (false);
$l1 = $l1;
$t39 = ($l1 === 0);
if ($t39) { break 2; }
C1029::f1029($l0, $l1);
} while (false);
return;
} while (false);
C1902::f1902(1110940);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
