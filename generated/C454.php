<?php
namespace AstroPHP\Internal\Generated;
final class C454 {
public static function f454($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
C452::f452($l0, 130);
$t0 = $l0 + 548; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
C911::f911(($l3 + 16) & 0xFFFFFFFF, $l0, $l2);
$t1 = $l3 + 36; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l3 + 32; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== 1);
if ($t3) { break 1; }
$l5 = $l2;
$t4 = $l3 + 40; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l9 = unpack('P', $__astroPHP_M, $t4)[1];
break 2;
} while (false);
C1504::f1504(($l3 + 8) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = C879::f879($l1, $l4, unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
$l6 = $t7;
do {
$t8 = $l0 + 328; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 320; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l5 !== (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t11 = $l0 + 324; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = (((unpack('V', $__astroPHP_M, $t11)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 328; $t15 = ($l5 + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l2 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l9 = (unpack('V', $__astroPHP_M, $t17)[1]) | -4294967296;
} while (false);
$l9 = $l9;
$l5 = $l5;
$t18 = $l0 + 548; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l6 = unpack('V', $__astroPHP_M, $t18)[1];
do {
do {
$t19 = $l0 + 544; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l7 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l7 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l2 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l8 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l8 >= 52);
if ($t22) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l8 = (($l8 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t23 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l8 < (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 1; }
$t25 = $l2 + 16; $t26 = $l8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l0 = $l8;
} while (false);
$l2 = $l0;
$l0 = $l2;
do {
$t27 = $l2;
if ($t27) { break 1; }
$t28 = C1786::f1786($l7, 4, 52);
$l0 = $t28;
} while (false);
do {
$l0 = $l0;
$t29 = $l0;
if ($t29) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = $l0 + 4; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 12; $t35 = $l4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 8; $t37 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 16; $t39 = 4294967295; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 48; $t41 = 4294967295; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 40; $t43 = $l9; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l0 + 36; $t45 = $l5; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 16; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l0 + 20; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l3 + 24; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l0 + 28; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
