<?php
namespace AstroPHP\Internal\Generated;
final class C372 {
public static function f372($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
do {
do {
do {
$t0 = $l0 + 220; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t3 = $l1 + 12; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 60; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l4 >= $l3);
if ($t6) { break 2; }
$l5 = $l3;
break 3;
} while (false);
$t7 = C827::f827($l0, 39);
$l3 = $t7;
break 4;
} while (false);
$l2 = $l2;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l2;
$l7 = $l3;
$l8 = ($l7 + 32) & 0xFFFFFFFF;
$l3 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l3;
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t8 = (($l3 + 1) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l5 = ord($__astroPHP_M[$t8]);
$t9 = $l5 + 1096320; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ord($__astroPHP_M[$t9]);
if ($t10) { break 2; }
$t11 = (($l3 + 2) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l5 = ord($__astroPHP_M[$t11]);
$t12 = $l5 + 1096320; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ord($__astroPHP_M[$t12]);
if ($t13) { break 5; }
$t14 = (($l3 + 3) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l5 = ord($__astroPHP_M[$t14]);
$t15 = $l5 + 1096320; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ord($__astroPHP_M[$t15]);
if ($t16) { break 4; }
$t17 = (($l3 + 4) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l3 = ord($__astroPHP_M[$t17]);
$t18 = $l3 + 1096320; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ord($__astroPHP_M[$t18]);
if ($t19) { break 3; }
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l3 = $l2;
$t20 = ($l2 === 32);
if ($t20) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l7;
$l3 = $l5;
$l2 = $l2;
break 7;
} while (false);
$l4 = $l7;
$l3 = $l3;
$l2 = ($l2 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l4 = $l7;
$l3 = $l5;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l4 = $l7;
$l3 = $l5;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l5 = $l8;
$l2 = ($l6 + 32) & 0xFFFFFFFF;
$l3 = $l8;
$t21 = ($l4 >= $l8);
if ($t21) { continue 1; }
break;
}
} while (false);
do {
$l3 = $l5;
$t22 = $l0 + 52; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l5 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l3 === $l5);
if ($t23) { break 1; }
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t24 = (($l3 + $l2) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l6 = ord($__astroPHP_M[$t24]);
$t25 = $l6 + 1096320; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ord($__astroPHP_M[$t25]);
if ($t26) { break 2; }
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l6;
$t27 = ((($l3 + $l6) & 0xFFFFFFFF) === $l5);
if ($t27) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l3;
$l3 = $l6;
$l2 = $l2;
break 2;
} while (false);
$t28 = $l0 + 56; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 64; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l0 + 48; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = C300::f300(unpack('V', $__astroPHP_M, $t30)[1], ($l5 - (unpack('V', $__astroPHP_M, $t31)[1])) & 0xFFFFFFFF);
$l2 = $t32;
do {
$t33 = $l0 + 160; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l3 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l0 + 152; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l3 !== (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t36 = $l0 + 156; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = (((unpack('V', $__astroPHP_M, $t36)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0 + 160; $t40 = ($l3 + 1) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l3 = 1;
break 2;
} while (false);
$l2 = ($l4 + $l2) & 0xFFFFFFFF;
$t41 = $l0 + 56; $t42 = $l2; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
do {
do {
$l3 = $l3;
$t43 = ($l3 === 39);
if ($t43) { break 1; }
$t44 = ($l3 === 92);
if ($t44) { break 2; }
C285::f285($l0);
$l3 = 1;
break 3;
} while (false);
$t45 = $l0 + 56; $t46 = ($l2 + 1) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$l3 = 160;
break 2;
} while (false);
$t47 = C303::f303($l0, ($l1 + 12) & 0xFFFFFFFF);
$l3 = $t47;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
