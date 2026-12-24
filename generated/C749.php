<?php
namespace AstroPHP\Internal\Generated;
final class C749 {
public static function f749($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) + 4294967264) & 0xFFFFFFFF;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 11; } elseif ($t1 === 3) { break 11; } elseif ($t1 === 4) { break 11; } elseif ($t1 === 5) { break 11; } elseif ($t1 === 6) { break 11; } elseif ($t1 === 7) { break 11; } elseif ($t1 === 8) { break 11; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 11; } elseif ($t1 === 11) { break 11; } elseif ($t1 === 12) { break 11; } elseif ($t1 === 13) { break 11; } elseif ($t1 === 14) { break 11; } elseif ($t1 === 15) { break 11; } elseif ($t1 === 16) { break 11; } elseif ($t1 === 17) { break 11; } elseif ($t1 === 18) { break 11; } elseif ($t1 === 19) { break 11; } elseif ($t1 === 20) { break 11; } elseif ($t1 === 21) { break 11; } elseif ($t1 === 22) { break 11; } elseif ($t1 === 23) { break 11; } elseif ($t1 === 24) { break 11; } elseif ($t1 === 25) { break 11; } elseif ($t1 === 26) { break 11; } elseif ($t1 === 27) { break 11; } elseif ($t1 === 28) { break 11; } elseif ($t1 === 29) { break 11; } elseif ($t1 === 30) { break 11; } elseif ($t1 === 31) { break 11; } elseif ($t1 === 32) { break 11; } elseif ($t1 === 33) { break 11; } elseif ($t1 === 34) { break 2; } elseif ($t1 === 35) { break 3; } else { break 11; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (unpack('V', $__astroPHP_M, $t2)[1]) + 68; $t4 = 1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
return;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l0 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l1 = ord($__astroPHP_M[$t6]);
$t7 = ($l1 + 4294967285) & 0xFFFFFFFF;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 9; } elseif ($t7 === 2) { break 9; } elseif ($t7 === 3) { break 9; } elseif ($t7 === 4) { break 9; } elseif ($t7 === 5) { break 9; } elseif ($t7 === 6) { break 9; } elseif ($t7 === 7) { break 9; } elseif ($t7 === 8) { break 5; } else { break 4; }
} while (false);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) + 4294967264) & 0xFFFFFFFF;
if ($t10 === 0) { break 5; } elseif ($t10 === 1) { break 6; } else { break 8; }
} while (false);
$t11 = $l0 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l0 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l0 + 28; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = C1584::f1584(ord($__astroPHP_M[$t12]));
$t14 = ($t13 === 0);
if ($t14) { break 7; }
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l1 === 0);
if ($t16) { break 7; }
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l0 = ((($l1) ? (unpack('V', $__astroPHP_M, $t17)[1]) : 0) + 20) & 0xFFFFFFFF;
$t18 = $l0; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l2 = ord($__astroPHP_M[$t18]);
$t19 = ($l2 === 255);
if ($t19) { break 7; }
$l0 = ($l1) ? $l0 : 0;
do {
do {
$t20 = ($l2 + 4294967285) & 0xFFFFFFFF;
if ($t20 === 0) { break 1; } elseif ($t20 === 1) { break 9; } elseif ($t20 === 2) { break 9; } elseif ($t20 === 3) { break 9; } elseif ($t20 === 4) { break 9; } elseif ($t20 === 5) { break 9; } elseif ($t20 === 6) { break 9; } elseif ($t20 === 7) { break 9; } elseif ($t20 === 8) { break 2; } else { break 9; }
} while (false);
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (unpack('V', $__astroPHP_M, $t21)[1]) + 34; $t23 = 1; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
return;
} while (false);
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (unpack('V', $__astroPHP_M, $t24)[1]) + 68; $t26 = 1; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
return;
} while (false);
$t27 = $l0 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = (unpack('V', $__astroPHP_M, $t27)[1]) + 34; $t29 = 1; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
return;
} while (false);
$t30 = ($l1 !== 64);
if ($t30) { break 5; }
} while (false);
$t31 = $l0 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = (unpack('V', $__astroPHP_M, $t31)[1]) + 68; $t33 = 1; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
return;
} while (false);
$t34 = $l0 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (unpack('V', $__astroPHP_M, $t34)[1]) + 28; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = C1584::f1584(ord($__astroPHP_M[$t35]));
$t37 = $t36;
if ($t37) { break 2; }
break 3;
} while (false);
$t38 = $l0 + 12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = (unpack('V', $__astroPHP_M, $t38)[1]) + 68; $t40 = 1; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255);
return;
} while (false);
$t41 = $l0 + 12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l0 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l0 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l1 === 0);
if ($t43) { break 1; }
$t44 = $l0 + 8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l0 = ((($l1) ? (unpack('V', $__astroPHP_M, $t44)[1]) : 0) + 20) & 0xFFFFFFFF;
$t45 = $l0; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ((ord($__astroPHP_M[$t45])) === 255);
if ($t46) { break 1; }
C553::f553($l0);
return;
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
