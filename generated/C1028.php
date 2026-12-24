<?php
namespace AstroPHP\Internal\Generated;
final class C1028 {
public static function f1028($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 < (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
do {
$t3 = $l0 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$l4 = ($l3 + 2) & 0xFFFFFFFF;
$l5 = ($l3 + 10) & 0xFFFFFFFF;
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$l7 = (($l5 < $l6)) ? $l5 : $l6;
$t5 = ($l4 < $l7);
if ($t5) { break 1; }
$l3 = $l4;
break 3;
} while (false);
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = ((((($l3 << (3 & 31)) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t6)[1])) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
do {
$l3 = $l3;
$t7 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l2 >= $l5);
if ($t8) { break 1; }
$l3 = $l4;
$l4 = $l5;
break 5;
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l5;
$t9 = ($l7 !== $l5);
if ($t9) { continue 1; }
break;
}
$l3 = $l7;
break 2;
} while (false);
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
$l8 = 0;
$t11 = $l0 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = unpack('V', $__astroPHP_M, $t11)[1];
$l5 = $l4;
$l3 = $l5;
do {
do {
do {
$t12 = $l4;
if ($t12 === 0) { break 3; } elseif ($t12 === 1) { break 2; } else { break 1; }
} while (false);
$l3 = $l5;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l3 = $l3;
$l5 = $l3 >> (1 & 31);
$t13 = $l4;
$l4 = ($l4 + $l5) & 0xFFFFFFFF;
$t14 = (($l7 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = (($l2 < (unpack('V', $__astroPHP_M, $t14)[1]))) ? $t13 : $l4;
$l8 = $l4;
$l5 = ($l3 - $l5) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = $l4;
$t15 = ($l5 > 1);
if ($t15) { continue 1; }
break;
}
} while (false);
$l3 = $l8;
$t16 = (($l7 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = ($l3 + ((int)(($l2 >= (unpack('V', $__astroPHP_M, $t16)[1]))))) & 0xFFFFFFFF;
} while (false);
$l4 = $l3;
$l3 = $l4;
$t17 = (($l7 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
break 2;
} while (false);
do {
$l9 = $l3;
$t18 = ($l6 !== $l9);
if ($t18) { break 1; }
$l3 = $l9;
$l4 = 4294967295;
break 2;
} while (false);
$t19 = $l0; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l10 = unpack('V', $__astroPHP_M, $t19)[1];
$l7 = ($l10 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = 0;
$l4 = ($l6 - $l9) & 0xFFFFFFFF;
$l5 = $l4;
$l3 = $l5;
do {
do {
do {
$t20 = $l4;
if ($t20 === 0) { break 3; } elseif ($t20 === 1) { break 2; } else { break 1; }
} while (false);
$l3 = $l5;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l3 = $l3;
$l5 = $l3 >> (1 & 31);
$t21 = $l4;
$l4 = ($l4 + $l5) & 0xFFFFFFFF;
$t22 = (($l7 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = (($l2 < (unpack('V', $__astroPHP_M, $t22)[1]))) ? $t21 : $l4;
$l8 = $l4;
$l5 = ($l3 - $l5) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = $l4;
$t23 = ($l5 > 1);
if ($t23) { continue 1; }
break;
}
} while (false);
$l3 = $l8;
$t24 = (($l7 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l3 = ($l3 + ((int)(($l2 >= (unpack('V', $__astroPHP_M, $t24)[1]))))) & 0xFFFFFFFF;
} while (false);
do {
$l4 = ($l3 + $l9) & 0xFFFFFFFF;
$t25 = ($l4 < $l6);
if ($t25) { break 1; }
$l3 = $l4;
$l4 = 4294967295;
break 2;
} while (false);
$l3 = $l4;
$t26 = (($l10 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l4 = unpack('V', $__astroPHP_M, $t26)[1];
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t27 = $l0 + 20; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l5 = ((unpack('V', $__astroPHP_M, $t29)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t30 = $l5; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l0 + 8; $t32 = $l3; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l0 + 16; $t35 = ($l3 - $l5) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 12; $t37 = ($l4 - $l3) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1; $t39 = ($l2 - $l5) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
