<?php
namespace AstroPHP\Internal\Generated;
final class C670 {
public static function f670($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l6 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 12; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 8; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$t4 = C271::f271($l7, ($l6 + 8) & 0xFFFFFFFF);
$l16 = $t4;
do {
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = unpack('V', $__astroPHP_M, $t5)[1];
if ($t6) { break 1; }
C269::f269($l6, $l1, 1, $l7, 1);
} while (false);
$l17 = __shru64($l16, 25);
$l18 = __mul64($l17, 72340172838076673);
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$l9 = $l8 & (($l16 & 0xFFFFFFFF));
$l10 = 0;
$l11 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l11;
$l13 = $l10;
$l14 = $l15;
do {
$l9 = $l9;
$t9 = (($l7 + $l9) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l19 = unpack('P', $__astroPHP_M, $t9)[1];
$l16 = $l19 ^ $l18;
$l16 = (($l16 ^ -1) & (__add64($l16, -72340172838076673))) & -9187201950435737472;
$t10 = ($l16 === 0);
if ($t10) { break 1; }
$l16 = $l16;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l16 = $l16;
$l15 = ((((((__ctz64($l16)) & 0xFFFFFFFF)) >> (3 & 31)) + $l9) & 0xFFFFFFFF) & $l8;
$l10 = ($l7 - (($l15 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = (($l10 + 4294967284) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l3 !== (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$l15 = $l15;
$l11 = 0;
$t13 = (($l10 + 4294967280) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = C1937::f1937($l2, unpack('V', $__astroPHP_M, $t13)[1], $l3);
$t15 = ($t14 === 0);
if ($t15) { break 5; }
} while (false);
$l20 = (__add64($l16, -1)) & $l16;
$l16 = $l20;
$t16 = (((int)(($l20 === 0))) === 0);
if ($t16) { continue 1; }
break;
}
} while (false);
do {
do {
$t17 = ($l13 === 0);
if ($t17) { break 1; }
$l15 = $l14;
$l10 = 1;
break 2;
} while (false);
$l16 = $l19 & -9187201950435737472;
$l15 = ((((((__ctz64($l16)) & 0xFFFFFFFF)) >> (3 & 31)) + $l9) & 0xFFFFFFFF) & $l8;
$l10 = (int)(($l16 !== 0));
} while (false);
$l15 = $l15;
do {
do {
$l10 = $l10;
$t18 = ($l10 === 0);
if ($t18) { break 1; }
$t19 = ((($l19 & ($l19 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t19) { break 2; }
} while (false);
$l11 = ($l12 + 8) & 0xFFFFFFFF;
$l9 = (($l11 + $l9) & 0xFFFFFFFF) & $l8;
$l15 = $l15;
$l10 = $l10;
$l11 = $l11;
continue 2;
} while (false);
break;
}
do {
do {
$t20 = (($l7 + $l15) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = (__s32((__s8_32(ord($__astroPHP_M[$t20])))) >= __s32(0));
if ($t21) { break 1; }
$l15 = $l15;
break 2;
} while (false);
$t22 = $l7; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l15 = (((__ctz64(((unpack('P', $__astroPHP_M, $t22)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$l11 = 1;
} while (false);
$l9 = $l15;
$l15 = $l11;
$l9 = ($l15) ? $l9 : (($l7 - (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
do {
do {
$t23 = ($l15 === 0);
if ($t23) { break 1; }
$l15 = ($l7 + $l9) & 0xFFFFFFFF;
$t24 = $l15; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l10 = ord($__astroPHP_M[$t24]);
$l11 = ($l17 & 0xFFFFFFFF);
$t25 = $l15; $t26 = $l11; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = (((($l7 + ((($l9 + 4294967288) & 0xFFFFFFFF) & $l8)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t28 = $l11; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 12; $t31 = ((unpack('V', $__astroPHP_M, $t29)[1]) + 1) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l1 + 8; $t34 = ((unpack('V', $__astroPHP_M, $t32)[1]) - ($l10 & 1)) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l1 = ($l7 - (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t35 = (($l1 + 4294967292) & 0xFFFFFFFF); $t36 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = (($l1 + 4294967288) & 0xFFFFFFFF); $t38 = $l4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = (($l1 + 4294967284) & 0xFFFFFFFF); $t40 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = (($l1 + 4294967280) & 0xFFFFFFFF); $t42 = $l2; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$l1 = 0;
break 2;
} while (false);
$l1 = ($l9 + 4294967288) & 0xFFFFFFFF;
$t43 = $l1; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l16 = unpack('P', $__astroPHP_M, $t43)[1];
$t44 = (($l9 + 4294967292) & 0xFFFFFFFF); $t45 = $l5; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 4; $t49 = $l16; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$l1 = 1;
} while (false);
$t50 = $l0; $t51 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
