<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3941 {
public static function f3941($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l5 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 40; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 36; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l6 = ($l0 + 124) & 0xFFFFFFFF;
$l7 = ($l0 + 144) & 0xFFFFFFFF;
$t4 = C3756::f3756($l7, ($l5 + 36) & 0xFFFFFFFF);
$l14 = $t4;
$t5 = $l5 + 44; $t6 = ($l5 + 36) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
$t7 = $l0 + 132; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = unpack('V', $__astroCompiler_M, $t7)[1];
if ($t8) { break 1; }
C3715::f3715(($l5 + 24) & 0xFFFFFFFF, $l6, 1, $l7, 1);
} while (false);
$t9 = $l5 + 52; $t10 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5 + 48; $t12 = ($l5 + 44) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l8 = 0;
$t13 = $l5 + 60; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 128; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l9 = unpack('V', $__astroCompiler_M, $t15)[1];
$l7 = $l9 & (($l14 & 0xFFFFFFFF));
$t16 = $l5 + 56; $t17 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l15 = __shru64($l14, 25);
$l16 = __mul64($l15, 72340172838076673);
$t18 = $l0 + 124; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l10 = unpack('V', $__astroCompiler_M, $t18)[1];
$l11 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = (($l10 + $l7) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l14 = unpack('P', $__astroCompiler_M, $t19)[1];
$t20 = $l5 + 64; $t21 = $l14; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$l17 = $l14 ^ $l16;
$t22 = $l5 + 72; $t23 = (($l17 ^ -1) & (__add64($l17, -72340172838076673))) & -9187201950435737472; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l5 + 16) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
$t24 = $l5 + 16; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((unpack('V', $__astroCompiler_M, $t24)[1]) !== 1);
if ($t25) { break 2; }
$t26 = $l5 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l12 = (((unpack('V', $__astroCompiler_M, $t26)[1]) + $l7) & 0xFFFFFFFF) & $l9;
$t27 = C3933::f3933(($l5 + 48) & 0xFFFFFFFF, $l12);
$t28 = ($t27 === 0);
if ($t28) { continue 1; }
break;
}
$l7 = ($l10 - (($l12 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = ($l7 + 4294967292) & 0xFFFFFFFF;
$t29 = $l10; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l6 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l10; $t31 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
$t32 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l10 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l7; $t34 = $l3; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
do {
$t35 = $l0 + 20; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l7 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l0 + 24; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ($l7 !== (unpack('V', $__astroCompiler_M, $t36)[1]));
if ($t37) { break 1; }
$t38 = C2399::f2399(($l0 + 16) & 0xFFFFFFFF, $l7, 1);
$t39 = (($t38 & 255) !== 2);
if ($t39) { break 5; }
$t40 = $l0 + 20; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l7 = unpack('V', $__astroCompiler_M, $t40)[1];
} while (false);
$t41 = $l0 + 20; $t42 = ($l7 + 1) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l0 = ((unpack('V', $__astroCompiler_M, $t43)[1]) + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t44 = $l0 + 12; $t45 = $l2; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 8; $t47 = $l1; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 4; $t49 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; $t51 = $l10; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 3;
} while (false);
do {
$t52 = $l8;
if ($t52) { break 1; }
C3956::f3956(($l5 + 8) & 0xFFFFFFFF, $l6, ($l5 + 64) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$t53 = $l5 + 12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l13 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l5 + 8; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l8 = unpack('V', $__astroCompiler_M, $t54)[1];
} while (false);
do {
do {
$t55 = ($l8 !== 1);
if ($t55) { break 1; }
$t56 = ((($l14 & ($l14 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t56) { break 2; }
} while (false);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$t57 = $l5 + 60; $t58 = $l11; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$l7 = (($l7 + $l11) & 0xFFFFFFFF) & $l9;
$t59 = $l5 + 56; $t60 = $l7; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t61 = C942::f942($l6, $l13);
$l0 = $t61;
$t62 = (($l10 + $l0) & 0xFFFFFFFF); if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
C3957::f3957($l6, $l0, ord($__astroCompiler_M[$t62]), ($l15 & 0xFFFFFFFF));
$t63 = $l6; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l0 = ((unpack('V', $__astroCompiler_M, $t63)[1]) - (($l0 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t64 = (($l0 + 4294967292) & 0xFFFFFFFF); $t65 = $l4; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = (($l0 + 4294967288) & 0xFFFFFFFF); $t67 = $l3; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = (($l0 + 4294967284) & 0xFFFFFFFF); $t69 = $l2; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = (($l0 + 4294967280) & 0xFFFFFFFF); $t71 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 80) & 0xFFFFFFFF;
return;
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
