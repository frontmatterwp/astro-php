<?php
namespace AstroPHP\Internal\Generated;
final class C854 {
public static function f854($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($l0 + 48) & 0xFFFFFFFF;
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l2;
$l4 = $l5;
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l5 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l5; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (__s32((__s8_32(ord($__astroPHP_M[$t3])))) > __s32(4294967295));
if ($t4) { break 2; }
$t5 = C297::f297($l1);
break 3;
} while (false);
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l0 + 56; $t7 = ($l5 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$l5 = $l2;
do {
do {
do {
$t9 = $l0 + 60; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l6 < $l2);
if ($t10) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l5;
$l8 = ($l7 + 32) & 0xFFFFFFFF;
$l5 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l5;
$l5 = ($l7 + $l2) & 0xFFFFFFFF;
$t11 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l9 = ord($__astroPHP_M[$t11]);
$t12 = $l9 + 1099136; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ord($__astroPHP_M[$t12]);
if ($t13) { break 2; }
$t14 = (($l5 + 1) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l9 = ord($__astroPHP_M[$t14]);
$t15 = $l9 + 1099136; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ord($__astroPHP_M[$t15]);
if ($t16) { break 5; }
$t17 = (($l5 + 2) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l9 = ord($__astroPHP_M[$t17]);
$t18 = $l9 + 1099136; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ord($__astroPHP_M[$t18]);
if ($t19) { break 4; }
$t20 = (($l5 + 3) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l5 = ord($__astroPHP_M[$t20]);
$t21 = $l5 + 1099136; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ord($__astroPHP_M[$t21]);
if ($t22) { break 3; }
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l5 = $l2;
$t23 = ($l2 === 32);
if ($t23) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l7;
$l5 = $l9;
$l2 = $l2;
break 7;
} while (false);
$l6 = $l7;
$l5 = $l5;
$l2 = ($l2 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l6 = $l7;
$l5 = $l9;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l6 = $l7;
$l5 = $l9;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l5 = $l8;
$t24 = ($l6 >= $l8);
if ($t24) { continue 1; }
break;
}
} while (false);
$l5 = $l5;
$t25 = $l0 + 52; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l9 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = ($l5 === $l9);
if ($t26) { break 2; }
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t27 = (($l5 + $l2) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l7 = ord($__astroPHP_M[$t27]);
$t28 = $l7 + 1099136; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ord($__astroPHP_M[$t28]);
if ($t29) { break 2; }
$l7 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l7;
$t30 = ((($l5 + $l7) & 0xFFFFFFFF) === $l9);
if ($t30) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l5;
$l5 = $l7;
$l2 = $l2;
} while (false);
$t31 = $l0 + 56; $t32 = ($l6 + $l2) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = ($l5 !== 60);
if ($t33) { break 3; }
$t34 = $l0 + 52; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 56; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l5 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ((((unpack('V', $__astroPHP_M, $t34)[1]) - $l5) & 0xFFFFFFFF) < 2);
if ($t36) { break 3; }
$t37 = $l5 + 1; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l5 = ord($__astroPHP_M[$t37]);
$t38 = ((((($l5 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t38) { break 3; }
do {
$l5 = ($l5 + 4294967263) & 0xFFFFFFFF;
$t39 = ($l5 > 29);
if ($t39) { break 1; }
$t40 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 536887297;
if ($t40) { break 4; }
} while (false);
$l5 = ($l3 & 1) ? $l4 : 4294967207;
$l2 = 1;
continue 2;
} while (false);
break;
}
$t41 = $l0 + 56; $t42 = $l9; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
} while (false);
return ($l3 & 1) ? $l4 : 4294967207;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
