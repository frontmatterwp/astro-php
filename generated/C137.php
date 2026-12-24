<?php
namespace AstroPHP\Internal\Generated;
final class C137 {
public static function f137($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l6 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 28; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 20; $t3 = 4294967296; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l21 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l6 + 40; $t6 = $l21; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l3; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l6 + 32; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l3 + 24; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l6 + 56; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 16; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l22 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = $l6 + 48; $t15 = $l22; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
do {
do {
$l7 = ($l22 & 0xFFFFFFFF);
$t16 = $l6 + 44; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l7 >= $l3);
if ($t17) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$l9 = ($l21 & 0xFFFFFFFF);
$t18 = ($l7 > $l9);
if ($t18) { break 1; }
$t19 = $l6 + 36; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l10 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l6 + 56; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l11 = ord($__astroPHP_M[$t20]);
$l12 = $l11;
$l13 = ($l6 + 52) & 0xFFFFFFFF;
$t21 = (((($l11 + $l13) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l14 = ord($__astroPHP_M[$t21]);
$l15 = $l14 & 255;
$l16 = (int)(($l11 < 5));
$l17 = 0;
$l18 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l19 = $l17;
$l8 = $l18;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l20 = $l8;
$l17 = ($l10 + $l20) & 0xFFFFFFFF;
do {
do {
do {
$l18 = ($l7 - $l20) & 0xFFFFFFFF;
$t22 = ($l18 > 7);
if ($t22) { break 1; }
$t23 = ($l7 !== $l20);
if ($t23) { break 2; }
$l8 = $l19;
break 6;
} while (false);
C1908::f1908(($l6 + 8) & 0xFFFFFFFF, $l14, $l17, $l18);
do {
$t24 = $l6 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) === 1);
if ($t25) { break 1; }
$l8 = $l19;
break 6;
} while (false);
$t26 = $l6 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
break 2;
} while (false);
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l3 = $l3;
$t27 = (($l17 + $l3) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) !== $l15);
if ($t28) { break 1; }
$l3 = $l3;
break 3;
} while (false);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l8;
$t29 = ($l18 !== $l8);
if ($t29) { continue 1; }
break;
}
$l8 = $l19;
break 4;
} while (false);
do {
$l3 = ((($l20 + $l3) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t30 = ($l3 < $l11);
if ($t30) { break 1; }
$t31 = ($l3 > $l9);
if ($t31) { break 1; }
do {
$t32 = ($l16 === 0);
if ($t32) { break 1; }
$l8 = ($l3 - $l11) & 0xFFFFFFFF;
$t33 = C1937::f1937(($l10 + $l8) & 0xFFFFFFFF, $l13, $l12);
$t34 = $t33;
if ($t34) { break 2; }
C1863::f1863(($l6 + 20) & 0xFFFFFFFF, ($l1 + $l19) & 0xFFFFFFFF, ($l8 - $l19) & 0xFFFFFFFF);
do {
$t35 = ($l5 === 0);
if ($t35) { break 1; }
$t36 = C1769::f1769(($l6 + 20) & 0xFFFFFFFF);
$l8 = $t36;
C1781::f1781($l8, $l5);
do {
$t37 = ($l5 === 0);
if ($t37) { break 1; }
$t38 = $l8 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l8 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t38)[1]) + (unpack('V', $__astroPHP_M, $t39)[1])) & 0xFFFFFFFF, $l4, $l5);
} while (false);
$t40 = $l8 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l8 + 8; $t42 = ((unpack('V', $__astroPHP_M, $t40)[1]) + $l5) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
} while (false);
$l17 = $l3;
$l18 = $l3;
$l8 = $l3;
$t43 = ($l7 >= $l3);
if ($t43) { continue 4; }
break 5;
} while (false);
$t44 = $l6 + 44; $t45 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C1872::f1872(0, $l12, 4, 1101520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l3;
$t46 = ($l7 >= $l3);
if ($t46) { continue 1; }
break;
}
break;
}
$l8 = $l19;
} while (false);
$l3 = $l8;
C1863::f1863(($l6 + 20) & 0xFFFFFFFF, ($l1 + $l3) & 0xFFFFFFFF, ($l2 - $l3) & 0xFFFFFFFF);
$t47 = $l6 + 28; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l0 + 8; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l6 + 20; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l0; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$__astroPHP_G0 = ($l6 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
