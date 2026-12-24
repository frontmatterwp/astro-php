<?php
namespace AstroPHP\Internal\Generated;
final class C1786 {
public static function f1786($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l3 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (unpack('V', $__astroPHP_M, $t3)[1]) + 20; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$l3 = (int)(($l4 >= $l5));
$l4 = ($l4 - $l5) & 0xFFFFFFFF;
} while (false);
$l6 = $l4;
$l7 = $l3;
$l3 = 0;
do {
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l8 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = ((unpack('V', $__astroPHP_M, $t6)[1]) + 4294967272) & 0xFFFFFFFF;
$t7 = (__s32($l4) < __s32(0));
if ($t7) { break 1; }
$l9 = (($l1 > 16)) ? $l1 : 16;
$l10 = ((($l2 + $l9) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l11 = $l10 & ((0 - $l9) & 0xFFFFFFFF);
$l12 = (2147483648 - $l9) & 0xFFFFFFFF;
$l13 = (int)(((__popcnt($l9)) > 1));
$l3 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l14 = (($l2 > 16336)) ? $l2 : 16336;
$l3 = (($l3 > $l14)) ? $l3 : $l14;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
do {
do {
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l4 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l2 >= $l4);
if ($t11) { break 1; }
$t12 = ($l3 < $l2);
if ($t12) { break 1; }
$t13 = ($l4 > 16335);
if ($t13) { break 1; }
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = (unpack('V', $__astroPHP_M, $t14)[1]) + 20; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t15)[1]) === 0);
if ($t16) { break 2; }
$t17 = ($l3 >= 16336);
if ($t17) { break 2; }
$l5 = 0;
break 4;
} while (false);
$t18 = ($l3 >= $l14);
if ($t18) { break 1; }
$l5 = 0;
break 3;
} while (false);
$t19 = ($l10 < $l2);
if ($t19) { break 4; }
do {
do {
$l4 = (($l3 > $l11)) ? $l3 : $l11;
$t20 = ($l4 < 4096);
if ($t20) { break 1; }
do {
$l5 = ($l4 + 4143) & 0xFFFFFFFF;
$t21 = ($l5 < (($l4 + 48) & 0xFFFFFFFF));
if ($t21) { break 1; }
$l4 = $l5 & 4294963200;
break 3;
} while (false);
$l5 = 0;
break 4;
} while (false);
$l4 = (1 << (((32 - (__clz32((($l4 + 47) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
} while (false);
$l4 = $l4;
$l15 = ($l4 + 4294967272) & 0xFFFFFFFF;
$l5 = ($l4 + 4294967248) & 0xFFFFFFFF;
$t22 = ($l15 < $l5);
if ($t22) { break 4; }
$l4 = 0;
do {
$t23 = $l7 & ((int)(($l6 < $l5)));
if ($t23) { break 1; }
do {
$l16 = $l13 | ((int)(($l15 > $l12)));
$t24 = ($l16 === 0);
if ($t24) { break 1; }
$l4 = 0;
break 2;
} while (false);
C87::f87();
$l4 = 0;
$l17 = ($l16) ? 0 : $l9;
$t25 = C83::f83($l15, $l17);
$l16 = $t25;
$t26 = ($l16 === 0);
if ($t26) { break 1; }
$t27 = $l8 + 20; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l18 = unpack('V', $__astroPHP_M, $t27)[1];
$l4 = ($l16 + $l5) & 0xFFFFFFFF;
$t28 = $l4 + 12; $t29 = $l8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l4 + 8; $t31 = $l15; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 4; $t33 = $l17; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l4; $t35 = $l16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 20; $t37 = ($l18 + $l5) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 16; $t39 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l4 = $l4;
} while (false);
$l3 = $l3 >> (1 & 31);
$l4 = $l4;
$l5 = $l4;
$t40 = ($l4 === 0);
if ($t40) { continue 1; }
break;
}
} while (false);
do {
$l3 = $l5;
$t41 = $l3;
if ($t41) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t42 = $l0 + 8; $t43 = $l3; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l3 + 16; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l2 = (((unpack('V', $__astroPHP_M, $t44)[1]) - $l2) & 0xFFFFFFFF) & ((0 - $l1) & 0xFFFFFFFF);
$t45 = $l3 + 16; $t46 = $l2; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$l3 = $l2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
C1789::f1789();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
