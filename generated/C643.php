<?php
namespace AstroPHP\Internal\Generated;
final class C643 {
public static function f643($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l8 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
$t0 = $l6; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l9 = (unpack('V', $__astroPHP_M, $t0)[1]) ? $l6 : 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l9 = $l9;
$t1 = $l9;
if ($t1) { break 1; }
$l10 = 0;
break 3;
} while (false);
$l11 = 0;
do {
$t2 = $l9 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l10 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l10 === 0);
if ($t3) { break 1; }
$l11 = __mul32($l10, 12);
$t4 = $l9; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l9 = $l9;
$t5 = (($l9 + 8) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) === 4);
if ($t6) { break 2; }
$l10 = ($l11 + 4294967284) & 0xFFFFFFFF;
$l11 = $l10;
$l9 = ($l9 + 12) & 0xFFFFFFFF;
$t7 = $l10;
if ($t7) { continue 1; }
break;
}
$l11 = 0;
break 2;
} while (false);
$l11 = $l9;
} while (false);
$l9 = 0;
$l11 = $l11;
$l10 = $l11;
$t8 = ($l11 === 0);
if ($t8) { continue 1; }
break;
}
} while (false);
do {
$l11 = $l10;
$t9 = ($l11 === 0);
if ($t9) { break 1; }
$t10 = $l11; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l11 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = C658::f658(unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1]);
$l9 = $t12;
do {
$t13 = $l1 + 328; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l11 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l1 + 320; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l11 !== (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t16 = $l1 + 324; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (((unpack('V', $__astroPHP_M, $t16)[1]) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t18 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 328; $t20 = ($l11 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$t21 = $l1 + 288; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l11 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l6 + 16; if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$l9 = (ord($__astroPHP_M[$t22]) | (ord($__astroPHP_M[$t22 + 1]) << 8));
$t23 = $l8 + 8; $t24 = 0; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l8 + 44; $t26 = 0; if ($t25 < 0 || $t25 + 2 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255);
$t27 = $l8 + 28; $t28 = 0; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = C542::f542($l1, $l11, $l8, ($l9 & 256) >> (8 & 31), 0, 0, 1, ($l8 + 28) & 0xFFFFFFFF);
$l12 = $t29;
$t30 = $l1 + 544; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l10 = unpack('V', $__astroPHP_M, $t30)[1];
$l11 = 2;
do {
$t31 = $l9 & 8;
if ($t31) { break 1; }
$l11 = 1;
$t32 = $l9 & 4;
if ($t32) { break 1; }
$l11 = ((($l9 >> (1 & 31)) & 1) + 4294967295) & 0xFFFFFFFF;
} while (false);
$l13 = $l11;
$t33 = $l1 + 548; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l14 = unpack('V', $__astroPHP_M, $t33)[1];
do {
do {
$t34 = $l10 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l6 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l6 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l15 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l15 >= 48);
if ($t36) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$l15 = (($l15 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t37 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l15 < (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
$t39 = $l6 + 16; $t40 = $l15; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l11 = $l15;
} while (false);
$l6 = $l11;
$l11 = $l6;
do {
$t41 = $l6;
if ($t41) { break 1; }
$t42 = C1786::f1786($l10, 4, 48);
$l11 = $t42;
} while (false);
do {
$l11 = $l11;
$t43 = $l11;
if ($t43) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = $l11 + 4; $t45 = $l14; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l11; $t47 = $l2; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l7; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l11 + 8; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l7 + 8; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l11 + 16; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l11 + 46; $t55 = $l13; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l11 + 45; $t57 = 0; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
$t58 = $l11 + 44; $t59 = ($l9 & 128) >> (7 & 31); if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = $l11 + 43; $t61 = ($l9 >> (4 & 31)) & 1; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$t62 = $l11 + 41; $t63 = 0; if ($t62 < 0 || $t62 + 2 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255);
$t64 = $l11 + 40; $t65 = $l3; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$t66 = $l11 + 36; $t67 = 4294967295; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l11 + 32; $t69 = $l12; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l11 + 28; $t71 = $l5; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l11 + 24; $t73 = $l4; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
C659::f659($l1, $l11);
$t74 = $l0 + 4; $t75 = $l11; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0; $t77 = 1; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
$__astroPHP_G0 = ($l8 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
