<?php
namespace AstroPHP\Internal\Generated;
final class C657 {
public static function f657($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l9 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l9;
$l10 = 0;
do {
$t0 = $l1 + 552; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = C602::f602($l1);
$l10 = $t2;
} while (false);
$l11 = $l10;
$l12 = 255;
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = (((((unpack('P', $__astroPHP_M, $t3)[1]) & 0xFFFFFFFF)) & 255) !== 103);
if ($t4) { break 1; }
$t5 = $l1 + 288; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = __shru64((unpack('P', $__astroPHP_M, $t5)[1]), 32); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l9 + 16) & 0xFFFFFFFF, $l1);
$t8 = $l9 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l18 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l9 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l18; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
C177::f177(($l9 + 8) & 0xFFFFFFFF, $l1, 1);
$t14 = $l9 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l10 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l9 + 8; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l12 = ord($__astroPHP_M[$t15]);
} while (false);
$l13 = $l12;
$l14 = $l10;
C480::f480($l1);
do {
$t16 = $l7 + 16; if ($t16 < 0 || $t16 + 2 > $__astroPHP_N) __oob($t16);
$l10 = (ord($__astroPHP_M[$t16]) | (ord($__astroPHP_M[$t16 + 1]) << 8));
$t17 = (($l10 & 44833) === 0);
if ($t17) { break 1; }
C395::f395($l1, $l7, 16606, 1);
} while (false);
$t18 = $l1 + 544; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l12 = unpack('V', $__astroPHP_M, $t18)[1];
do {
do {
$t19 = (($l10 & 8) === 0);
if ($t19) { break 1; }
$l7 = 2;
break 2;
} while (false);
do {
$t20 = (($l10 & 4) === 0);
if ($t20) { break 1; }
$l7 = 1;
break 2;
} while (false);
$l7 = ((($l10 >> (1 & 31)) & 1) + 4294967295) & 0xFFFFFFFF;
} while (false);
$l15 = $l7;
$t21 = $l1 + 548; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l16 = unpack('V', $__astroPHP_M, $t21)[1];
do {
do {
$t22 = $l12 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l7 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l7 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l17 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l17 >= 56);
if ($t24) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l17 = (($l17 + 4294967240) & 0xFFFFFFFF) & 4294967292;
$t25 = $l7; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l17 < (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
$t27 = $l7 + 16; $t28 = $l17; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l1 = $l17;
} while (false);
$l7 = $l1;
$l1 = $l7;
do {
$t29 = $l7;
if ($t29) { break 1; }
$t30 = C1786::f1786($l12, 4, 56);
$l1 = $t30;
} while (false);
do {
$l1 = $l1;
$t31 = $l1;
if ($t31) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l1 + 4; $t33 = $l16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1; $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l8; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l1 + 8; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l8 + 8; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l1 + 16; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l1 + 53; $t43 = $l15; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$t44 = $l1 + 52; $t45 = $l6; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$t46 = $l1 + 51; $t47 = ($l10 & 128) >> (7 & 31); if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l1 + 50; $t49 = ($l10 >> (4 & 31)) & 1; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
$t50 = $l1 + 49; $t51 = $l5; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l1 + 48; $t53 = ($l10 >> (6 & 31)) & 1; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$t54 = $l1 + 44; $t55 = 4294967295; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 40; $t57 = $l14; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 36; $t59 = $l13; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = $l1 + 32; $t61 = $l11; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 28; $t63 = $l4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1 + 24; $t65 = $l3; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$t66 = $l0 + 4; $t67 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0; $t69 = 3; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
$__astroPHP_G0 = ($l9 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
