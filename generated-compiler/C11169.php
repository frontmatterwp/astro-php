<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11169 {
public static function f11169($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l3 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l5 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
C10545::f10545(($l3 + 52) & 0xFFFFFFFF, $l1, $l2, 5);
do {
$t5 = $l3 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967294);
if ($t6) { break 1; }
$t7 = $l2 + 5; $t8 = $l4; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 28; $t11 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 24; $t13 = $l7; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 20; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
do {
do {
do {
$t16 = $l3 + 52; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) === 4294967294);
if ($t17) { break 1; }
C7435::f7435(($l3 + 52) & 0xFFFFFFFF);
$t18 = $l2 + 5; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l7 = ord($__astroCompiler_M[$t18]);
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l5 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l5 + 24; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l9 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l5 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l10 = unpack('V', $__astroCompiler_M, $t22)[1];
C7704::f7704(($l3 + 88) & 0xFFFFFFFF, $l2, $l1);
do {
do {
do {
do {
$t23 = $l3 + 88; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) !== 4294967294);
if ($t24) { break 1; }
do {
do {
do {
do {
$t25 = $l3 + 92; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = unpack('V', $__astroCompiler_M, $t25)[1];
if ($t26 === 0) { break 2; } elseif ($t26 === 1) { break 3; } else { break 1; }
} while (false);
C7511::f7511($l3, $l2);
$l5 = 33;
$l1 = 0;
$t27 = $l3 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l6 = unpack('V', $__astroCompiler_M, $t28)[1];
break 3;
} while (false);
$t29 = $l3 + 96; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l5 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l3 + 124; $t31 = $l5; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l11 = unpack('g', $__astroCompiler_M, $t32)[1];
C7563::f7563(($l3 + 124) & 0xFFFFFFFF);
$l5 = 4294967294;
$l1 = 1;
break 6;
} while (false);
$l5 = 4294967294;
$l1 = 1;
$t33 = $l3 + 96; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l11 = unpack('g', $__astroCompiler_M, $t33)[1];
} while (false);
C7703::f7703(($l3 + 92) & 0xFFFFFFFF);
$t34 = ($l1 === 0);
if ($t34) { break 2; }
$l5 = 4294967294;
break 3;
} while (false);
C7511::f7511(($l3 + 8) & 0xFFFFFFFF, $l2);
$t35 = $l3 + 12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l4 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l3 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l6 = unpack('V', $__astroCompiler_M, $t36)[1];
C7754::f7754(($l3 + 88) & 0xFFFFFFFF);
$l5 = 33;
} while (false);
$t37 = $l2 + 5; $t38 = $l7; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$t39 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l1 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l1 + 28; $t41 = $l8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l1 + 24; $t43 = $l9; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 20; $t45 = $l10; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
$l1 = 0;
} while (false);
$t46 = $l3 + 48; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l3 + 44; $t49 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 24; $t51 = $l11; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
__stb($__astroCompiler_M, $t50, pack('g', $t51));
$t52 = $l3 + 20; $t53 = $l1; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 16; $t55 = $l5; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = ($l5 !== 4294967294);
if ($t56) { break 2; }
$t57 = $l0 + 8; $t58 = $l11; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
__stb($__astroCompiler_M, $t57, pack('g', $t58));
$t59 = $l0 + 4; $t60 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0; $t62 = 4294967294; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C7435::f7435(($l3 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t63 = $l3 + 56; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l11 = unpack('g', $__astroCompiler_M, $t63)[1];
do {
do {
do {
$t64 = $l3 + 60; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$l2 = ord($__astroCompiler_M[$t64]);
$t65 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t65 === 0) { break 3; } elseif ($t65 === 1) { break 1; } elseif ($t65 === 2) { break 1; } elseif ($t65 === 3) { break 2; } else { break 1; }
} while (false);
C11753::f11753(1204335, 40, 1216928);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 0;
} while (false);
$t66 = $l0 + 8; $t67 = $l11; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
__stb($__astroCompiler_M, $t66, pack('g', $t67));
$t68 = $l0 + 4; $t69 = $l2; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0; $t71 = 4294967294; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
C7435::f7435(($l3 + 52) & 0xFFFFFFFF);
break 2;
} while (false);
C7435::f7435(($l3 + 16) & 0xFFFFFFFF);
C9032::f9032($l0, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
