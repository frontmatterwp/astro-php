<?php
namespace AstroPHP\Internal\Generated;
final class C299 {
public static function f299($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l19 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 12; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = C1641::f1641($l6, ($l5 + 12) & 0xFFFFFFFF);
$l15 = $t2;
do {
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = unpack('V', $__astroPHP_M, $t3)[1];
if ($t4) { break 1; }
C275::f275($l5, $l1, 1, $l6, 1);
} while (false);
$l16 = __shru64($l15, 25);
$l17 = __mul64(($l16 & 127), 72340172838076673);
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
$l6 = $l8 & (($l15 & 0xFFFFFFFF));
$l9 = 0;
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l10;
$l10 = $l9;
$l12 = $l13;
do {
$l6 = $l6;
$t7 = (($l7 + $l6) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l18 = unpack('P', $__astroPHP_M, $t7)[1];
$l15 = $l18 ^ $l17;
$l15 = (($l15 ^ -1) & (__add64($l15, -72340172838076673))) & -9187201950435737472;
$t8 = ($l15 === 0);
if ($t8) { break 1; }
$l15 = $l15;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l15 = $l15;
$l14 = ((((((__ctz64($l15)) & 0xFFFFFFFF)) >> (3 & 31)) + $l6) & 0xFFFFFFFF) & $l8;
$l13 = $l14;
$l9 = 0;
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = C1727::f1727(($l5 + 12) & 0xFFFFFFFF, ((((unpack('V', $__astroPHP_M, $t9)[1]) + (__mul32(((0 - $l14) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
$t11 = $t10;
if ($t11) { break 4; }
$l19 = (__add64($l15, -1)) & $l15;
$l15 = $l19;
$t12 = (((int)(($l19 === 0))) === 0);
if ($t12) { continue 1; }
break;
}
} while (false);
do {
do {
$t13 = ($l10 === 0);
if ($t13) { break 1; }
$l13 = $l12;
$l9 = 1;
break 2;
} while (false);
$l15 = $l18 & -9187201950435737472;
$l13 = ((((((__ctz64($l15)) & 0xFFFFFFFF)) >> (3 & 31)) + $l6) & 0xFFFFFFFF) & $l8;
$l9 = (int)(($l15 !== 0));
} while (false);
$l13 = $l13;
do {
do {
$l9 = $l9;
$t14 = ($l9 === 0);
if ($t14) { break 1; }
$t15 = ((($l18 & ($l18 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t15) { break 2; }
} while (false);
$l10 = ($l11 + 8) & 0xFFFFFFFF;
$l6 = (($l10 + $l6) & 0xFFFFFFFF) & $l8;
$l13 = $l13;
$l9 = $l9;
$l10 = $l10;
continue 2;
} while (false);
break;
}
do {
do {
$t16 = (($l7 + $l13) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = (__s32((__s8_32(ord($__astroPHP_M[$t16])))) >= __s32(0));
if ($t17) { break 1; }
$l13 = $l13;
break 2;
} while (false);
$t18 = $l7; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l13 = (((__ctz64(((unpack('P', $__astroPHP_M, $t18)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$l9 = 1;
} while (false);
$l6 = $l13;
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
$l13 = $l9;
$l6 = ($l13) ? $l6 : (($l8 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF);
do {
do {
$t20 = ($l13 === 0);
if ($t20) { break 1; }
$l13 = ($l8 + $l6) & 0xFFFFFFFF;
$t21 = $l13; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l9 = ord($__astroPHP_M[$t21]);
$l10 = (($l16 & 0xFFFFFFFF)) & 127;
$t22 = $l13; $t23 = $l10; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (((($l8 + ((unpack('V', $__astroPHP_M, $t24)[1]) & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t26 = $l10; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = $l1 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 12; $t29 = ((unpack('V', $__astroPHP_M, $t27)[1]) + 1) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 8; $t32 = ((unpack('V', $__astroPHP_M, $t30)[1]) - ($l9 & 1)) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$l1 = ($l8 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$t33 = (($l1 + 4294967292) & 0xFFFFFFFF); $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = (($l1 + 4294967288) & 0xFFFFFFFF); $t36 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = (($l1 + 4294967284) & 0xFFFFFFFF); $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l6 = 0;
break 2;
} while (false);
$l1 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t39 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l2 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l1; $t41 = $l4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = ($l6 + 4294967288) & 0xFFFFFFFF;
$t42 = $l1; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l6 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l1; $t44 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l1 = $l2;
$l6 = $l6;
} while (false);
$t45 = $l0 + 4; $t46 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = $l6; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
