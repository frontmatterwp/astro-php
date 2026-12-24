<?php
namespace AstroPHP\Internal\Generated;
final class C914 {
public static function f914($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 8; } elseif ($t2 === 4) { break 4; } else { break 1; }
} while (false);
$t3 = (($l2 & 255) === 0);
if ($t3) { break 4; }
$s0 = 0;
return $s0;
} while (false);
$t4 = (($l2 & 255) === 1);
if ($t4) { break 4; }
$s0 = 0;
return $s0;
} while (false);
$t5 = (($l2 & 255) === 2);
if ($t5) { break 4; }
$s0 = 0;
return $s0;
} while (false);
$s0 = (int)((($l2 & 255) === 4));
return $s0;
} while (false);
$l3 = 0;
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l0 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l2 !== (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 4; }
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = C1937::f1937(unpack('V', $__astroPHP_M, $t11)[1], unpack('V', $__astroPHP_M, $t12)[1], $l2);
$l3 = (int)(($t13 === 0));
break 4;
} while (false);
do {
$t14 = $l0 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l0 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l2 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l1 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l2 === (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l3 = 0;
$t19 = $l0 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) !== (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 3; }
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = C1937::f1937(unpack('V', $__astroPHP_M, $t22)[1], unpack('V', $__astroPHP_M, $t23)[1], $l2);
$s0 = (int)(($t24 === 0));
return $s0;
} while (false);
do {
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l0 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l0 + 20; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l1 + 20; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ($l2 === (unpack('V', $__astroPHP_M, $t28)[1]));
if ($t29) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t30 = $l0 + 16; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = C1937::f1937(unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1], $l2);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l3 = 0;
$t34 = $l0 + 40; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l2 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l1 + 40; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l2 !== (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 2; }
$t37 = $l0 + 36; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 36; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = C1937::f1937(unpack('V', $__astroPHP_M, $t37)[1], unpack('V', $__astroPHP_M, $t38)[1], $l2);
$s0 = (int)(($t39 === 0));
return $s0;
} while (false);
$l3 = 0;
$t40 = (($l2 & 255) !== 3);
if ($t40) { break 1; }
$t41 = $l0 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l1 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = C880::f880(unpack('V', $__astroPHP_M, $t41)[1], unpack('V', $__astroPHP_M, $t42)[1]);
$s0 = $t43;
return $s0;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
