<?php
namespace AstroPHP\Internal\Generated;
final class C580 {
public static function f580($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l6 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 126);
if ($t1) { break 1; }
$l1 = $l4;
$l4 = $l3;
break 2;
} while (false);
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l14 = unpack('P', $__astroPHP_M, $t2)[1];
$l7 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
$t3 = $l1 + 548; $t4 = $l7; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C151::f151(($l6 + 32) & 0xFFFFFFFF, $l1);
$t5 = $l6 + 32; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l15 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l6 + 40; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 296; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 288; $t10 = $l15; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l1 + 553; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l8 = ord($__astroPHP_M[$t11]);
$t12 = $l1 + 553; $t13 = $l8 | 1; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
C177::f177(($l6 + 24) & 0xFFFFFFFF, $l1, 0);
$t14 = $l6 + 28; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l9 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l6 + 24; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l10 = ord($__astroPHP_M[$t15]);
$t16 = $l1 + 553; $t17 = $l8; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
do {
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l8 = ((unpack('P', $__astroPHP_M, $t18)[1]) & 0xFFFFFFFF);
$t19 = (($l8 & 255) === 99);
if ($t19) { break 1; }
C154::f154(($l6 + 16) & 0xFFFFFFFF, $l8);
$t20 = $l6 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l6 + 20; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 288; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l15 = unpack('P', $__astroPHP_M, $t22)[1];
$t23 = C581::f581(unpack('V', $__astroPHP_M, $t20)[1], unpack('V', $__astroPHP_M, $t21)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), ($l14 & 0xFFFFFFFF), $l7);
C144::f144($l1, $t23);
} while (false);
do {
$t24 = $l1 + 296; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = (((((((unpack('P', $__astroPHP_M, $t24)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t25) { break 1; }
$t26 = $l1 + 298; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = (((ord($__astroPHP_M[$t26])) & 1) === 0);
if ($t27) { break 1; }
$t28 = $l1 + 288; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l15 = unpack('P', $__astroPHP_M, $t28)[1];
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t29 = $l1 + 292; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 548; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C151::f151(($l6 + 32) & 0xFFFFFFFF, $l1);
$t32 = $l6 + 32; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l15 = unpack('P', $__astroPHP_M, $t32)[1];
$t33 = $l6 + 40; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 296; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l1 + 288; $t37 = $l15; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
C177::f177(($l6 + 8) & 0xFFFFFFFF, $l1, $l5);
$t38 = $l1 + 548; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l8 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l6 + 12; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l7 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l6 + 8; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l11 = ord($__astroPHP_M[$t40]);
do {
do {
$t41 = $l1 + 544; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l12 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l12 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l5 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l5 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l13 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l13 >= 36);
if ($t44) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l13 = (($l13 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t45 = $l5; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ($l13 < (unpack('V', $__astroPHP_M, $t45)[1]));
if ($t46) { break 1; }
$t47 = $l5 + 16; $t48 = $l13; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l1 = $l13;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t49 = $l5;
if ($t49) { break 1; }
$t50 = C1786::f1786($l12, 4, 36);
$l1 = $t50;
} while (false);
$l1 = $l1;
$t51 = ($l1 === 0);
if ($t51) { break 2; }
$t52 = $l1 + 32; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 28; $t55 = $l7; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 24; $t57 = $l11; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
$t58 = $l1 + 20; $t59 = $l9; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 16; $t61 = $l10; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$t62 = $l1 + 12; $t63 = $l4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1 + 8; $t65 = $l3; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$t66 = $l1 + 4; $t67 = $l8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1; $t69 = $l2; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$l1 = $l1;
$l4 = 18;
} while (false);
$t70 = $l0 + 4; $t71 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0; $t73 = $l4; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
$__astroPHP_G0 = ($l6 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
