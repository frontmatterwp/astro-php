<?php
namespace AstroPHP\Internal\Generated;
final class C1100 {
public static function f1100($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = ($l2 + (((unpack('V', $__astroPHP_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = $l2;
$l5 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l5;
$l5 = ($l2 + 8) & 0xFFFFFFFF;
$t2 = $l4;
$l4 = (int)(($l2 === $l3));
$l6 = ($l4) ? $t2 : $l5;
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l4 = $l6;
$l5 = $l5;
$l7 = $l2;
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 255);
if ($t5) { continue 2; }
} while (false);
do {
$l2 = $l7;
$t6 = ($l2 === 0);
if ($t6) { break 1; }
C1101::f1101($l0, $l2);
$l4 = $l6;
$l5 = $l6;
continue 2;
} while (false);
break;
}
do {
do {
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l2 === 0);
if ($t8) { break 1; }
do {
$t9 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l6 === 0);
if ($t10) { break 1; }
do {
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t11)[1])) & 0xFFFFFFFF;
$t12 = $l0 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l6 < (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t14 = $l0 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l2; $t16 = ((unpack('V', $__astroPHP_M, $t14)[1]) + $l6) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
do {
do {
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l6 = ord($__astroPHP_M[$t17]);
$t18 = (((($l6 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t18) { break 1; }
C1065::f1065($l0, ($l2 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t19 = (($l6 & 62) !== 8);
if ($t19) { break 3; }
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
do {
$t21 = (($l6 & 255) !== 8);
if ($t21) { break 1; }
do {
$t22 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l6 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l6 === 0);
if ($t23) { break 1; }
do {
$t24 = $l0 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t24)[1])) & 0xFFFFFFFF;
$t25 = $l0 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l6 < (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t27 = $l0 + 16; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l4; $t29 = ((unpack('V', $__astroPHP_M, $t27)[1]) + $l6) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} while (false);
C1100::f1100($l0, $l4);
$t30 = $l4 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l6 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l6 === 0);
if ($t31) { break 2; }
do {
$t32 = $l0 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t32)[1])) & 0xFFFFFFFF;
$t33 = $l0 + 12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ($l6 < (unpack('V', $__astroPHP_M, $t33)[1]));
if ($t34) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t35 = $l0 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l4 + 4; $t37 = ((unpack('V', $__astroPHP_M, $t35)[1]) + $l6) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
break 2;
} while (false);
C1102::f1102($l0, $l4);
} while (false);
$t38 = $l2 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l6 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l6 === 0);
if ($t39) { break 1; }
do {
$t40 = $l0 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t40)[1])) & 0xFFFFFFFF;
$t41 = $l0 + 12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = ($l6 < (unpack('V', $__astroPHP_M, $t41)[1]));
if ($t42) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t43 = $l0 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l2 + 4; $t45 = ((unpack('V', $__astroPHP_M, $t43)[1]) + $l6) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
return;
} while (false);
C1902::f1902(1110828);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
