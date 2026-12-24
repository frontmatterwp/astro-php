<?php
namespace AstroPHP\Internal\Generated;
final class C444 {
public static function f444($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l1 + 8) & 0xFFFFFFFF;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 48; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 44; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 56; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l8 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 52; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l9 = unpack('V', $__astroPHP_M, $t5)[1];
do {
do {
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l10 = (int)(((ord($__astroPHP_M[$t6])) === 255));
$t7 = ($l10 === 0);
if ($t7) { break 1; }
$l11 = 2;
break 2;
} while (false);
C1576::f1576(($l2 + 32) & 0xFFFFFFFF, $l3);
$t8 = $l2 + 36; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l12 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 32; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l13 = unpack('V', $__astroPHP_M, $t9)[1];
C1591::f1591(($l2 + 24) & 0xFFFFFFFF, $l3);
$l11 = 0;
$t10 = $l2 + 24; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l14 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l2 + 28; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l15 = unpack('V', $__astroPHP_M, $t11)[1];
$l13 = $l13;
$l12 = $l12;
} while (false);
$l12 = $l12;
$l13 = $l13;
$l15 = $l15;
$l14 = $l14;
$l16 = $l11;
$t12 = $l1 + 84; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l17 = ord($__astroPHP_M[$t12]);
do {
do {
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l11 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) !== $l11);
if ($t15) { break 1; }
$t16 = C423::f423($l0, $l11, 1);
$l11 = $t16 & 255;
$t17 = ($l11 !== 2);
if ($t17) { break 2; }
} while (false);
$t18 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l18 = unpack('V', $__astroPHP_M, $t19)[1];
$l11 = ((unpack('V', $__astroPHP_M, $t18)[1]) + (__mul32($l18, 96))) & 0xFFFFFFFF;
$t20 = $l11 + 92; $t21 = $l17; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$t22 = $l11 + 72; $t23 = 2; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = $l11 + 68; $t25 = $l12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l11 + 64; $t27 = $l13; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l11 + 60; $t29 = $l15; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l11 + 56; $t31 = $l14; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l11 + 52; $t33 = $l16; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l11 + 32; $t35 = ($l10) ? 2 : 1; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$t36 = $l11 + 28; $t37 = $l8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l11 + 24; $t39 = $l9; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l11 + 20; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l11 + 16; $t43 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l11 + 12; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l11 + 8; $t47 = $l5; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l11 + 4; $t49 = $l4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l11; $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0 + 4; $t53 = ($l18 + 1) & 0xFFFFFFFF; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
do {
$t54 = $l3; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$t55 = ((ord($__astroPHP_M[$t54])) === 255);
if ($t55) { break 1; }
C1576::f1576(($l2 + 16) & 0xFFFFFFFF, $l3);
$t56 = $l2 + 20; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l11 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l2 + 16; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l4 = unpack('V', $__astroPHP_M, $t57)[1];
C1591::f1591(($l2 + 8) & 0xFFFFFFFF, $l3);
$t58 = $l2 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l2 + 12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
C424::f424($l0, $l4, $l11, unpack('V', $__astroPHP_M, $t58)[1], unpack('V', $__astroPHP_M, $t59)[1]);
} while (false);
$t60 = $l2 + 61; $t61 = 0; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$t62 = $l2 + 56; $t63 = $l6; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 52; $t65 = $l7; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 84; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$t67 = $l2 + 60; $t68 = ord($__astroPHP_M[$t66]); if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l1; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l2 + 44; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
C441::f441($l0, $l9, $l8, ($l2 + 44) & 0xFFFFFFFF);
$t72 = $l0 + 176; $t73 = 1; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l11 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
