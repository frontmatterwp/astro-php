<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4659 {
public static function f4659($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 32; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 24; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l2 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 36; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$l6 = ($l4 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l3 + 44; $t10 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l7 = ($l2 + 268) & 0xFFFFFFFF;
$l8 = ($l2 + 320) & 0xFFFFFFFF;
$l9 = 0;
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = ($l9 + 1) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$t11 = ($l4 === $l6);
if ($t11) { break 1; }
do {
$t12 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l11 = ord($__astroCompiler_M[$t12]);
$t13 = ($l11 === 255);
if ($t13) { break 1; }
$t14 = (($l4 + 4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l12 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l11;
if ($t15 === 0) { break 5; } elseif ($t15 === 1) { break 5; } elseif ($t15 === 2) { break 5; } elseif ($t15 === 3) { break 5; } elseif ($t15 === 4) { break 5; } elseif ($t15 === 5) { break 5; } elseif ($t15 === 6) { break 5; } elseif ($t15 === 7) { break 5; } elseif ($t15 === 8) { break 5; } elseif ($t15 === 9) { break 5; } elseif ($t15 === 10) { break 5; } elseif ($t15 === 11) { break 5; } elseif ($t15 === 12) { break 5; } elseif ($t15 === 13) { break 5; } elseif ($t15 === 14) { break 5; } elseif ($t15 === 15) { break 5; } elseif ($t15 === 16) { break 5; } elseif ($t15 === 17) { break 5; } elseif ($t15 === 18) { break 5; } elseif ($t15 === 19) { break 5; } elseif ($t15 === 20) { break 5; } elseif ($t15 === 21) { break 5; } elseif ($t15 === 22) { break 5; } elseif ($t15 === 23) { break 5; } elseif ($t15 === 24) { break 5; } elseif ($t15 === 25) { break 5; } elseif ($t15 === 26) { break 5; } elseif ($t15 === 27) { break 5; } elseif ($t15 === 28) { break 5; } elseif ($t15 === 29) { break 5; } elseif ($t15 === 30) { break 5; } elseif ($t15 === 31) { break 5; } elseif ($t15 === 32) { break 5; } elseif ($t15 === 33) { break 5; } elseif ($t15 === 34) { break 5; } elseif ($t15 === 35) { break 5; } elseif ($t15 === 36) { break 5; } elseif ($t15 === 37) { break 5; } elseif ($t15 === 38) { break 5; } elseif ($t15 === 39) { break 5; } elseif ($t15 === 40) { break 3; } elseif ($t15 === 41) { break 3; } elseif ($t15 === 42) { break 3; } elseif ($t15 === 43) { break 3; } elseif ($t15 === 44) { break 3; } elseif ($t15 === 45) { break 3; } elseif ($t15 === 46) { break 3; } elseif ($t15 === 47) { break 3; } elseif ($t15 === 48) { break 5; } elseif ($t15 === 49) { break 5; } elseif ($t15 === 50) { break 5; } elseif ($t15 === 51) { break 3; } elseif ($t15 === 52) { break 3; } elseif ($t15 === 53) { break 3; } elseif ($t15 === 54) { break 3; } elseif ($t15 === 55) { break 3; } elseif ($t15 === 56) { break 3; } elseif ($t15 === 57) { break 3; } elseif ($t15 === 58) { break 3; } elseif ($t15 === 59) { break 3; } elseif ($t15 === 60) { break 3; } elseif ($t15 === 61) { break 3; } elseif ($t15 === 62) { break 3; } elseif ($t15 === 63) { break 3; } elseif ($t15 === 64) { break 6; } elseif ($t15 === 65) { break 4; } else { break 5; }
} while (false);
$l6 = ($l4 + 16) & 0xFFFFFFFF;
$l5 = ($l9 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t16 = $l3 + 48; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 40; $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C3922::f3922(($l3 + 40) & 0xFFFFFFFF);
$t20 = $l3 + 24; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l3 + 32; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 16; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l0 + 28; $t27 = 4294967295; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 24; $t29 = $l10; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
break 7;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3555::f3555(($l3 + 24) & 0xFFFFFFFF, 255, 0);
break 3;
} while (false);
do {
do {
$t33 = $l11;
if ($t33 === 0) { break 2; } elseif ($t33 === 1) { break 2; } elseif ($t33 === 2) { break 2; } elseif ($t33 === 3) { break 2; } elseif ($t33 === 4) { break 2; } elseif ($t33 === 5) { break 2; } elseif ($t33 === 6) { break 2; } elseif ($t33 === 7) { break 2; } elseif ($t33 === 8) { break 2; } elseif ($t33 === 9) { break 2; } elseif ($t33 === 10) { break 2; } elseif ($t33 === 11) { break 2; } elseif ($t33 === 12) { break 2; } elseif ($t33 === 13) { break 2; } elseif ($t33 === 14) { break 2; } elseif ($t33 === 15) { break 2; } elseif ($t33 === 16) { break 2; } elseif ($t33 === 17) { break 2; } elseif ($t33 === 18) { break 2; } elseif ($t33 === 19) { break 2; } elseif ($t33 === 20) { break 2; } elseif ($t33 === 21) { break 2; } elseif ($t33 === 22) { break 2; } elseif ($t33 === 23) { break 2; } elseif ($t33 === 24) { break 2; } elseif ($t33 === 25) { break 2; } elseif ($t33 === 26) { break 2; } elseif ($t33 === 27) { break 2; } elseif ($t33 === 28) { break 2; } elseif ($t33 === 29) { break 2; } elseif ($t33 === 30) { break 2; } elseif ($t33 === 31) { break 2; } elseif ($t33 === 32) { break 2; } elseif ($t33 === 33) { break 2; } elseif ($t33 === 34) { break 2; } elseif ($t33 === 35) { break 2; } elseif ($t33 === 36) { break 2; } elseif ($t33 === 37) { break 2; } elseif ($t33 === 38) { break 2; } elseif ($t33 === 39) { break 2; } elseif ($t33 === 40) { break 1; } elseif ($t33 === 41) { break 1; } elseif ($t33 === 42) { break 1; } elseif ($t33 === 43) { break 1; } elseif ($t33 === 44) { break 1; } elseif ($t33 === 45) { break 1; } elseif ($t33 === 46) { break 1; } elseif ($t33 === 47) { break 1; } elseif ($t33 === 48) { break 2; } elseif ($t33 === 49) { break 2; } elseif ($t33 === 50) { break 2; } else { break 1; }
} while (false);
C11813::f11813(1114800, 43, ($l3 + 63) & 0xFFFFFFFF, 1114876, 1118100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4664::f4664(($l3 + 16) & 0xFFFFFFFF, $l11, $l12, $l2);
$t34 = $l3 + 16; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 20; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C3555::f3555(($l3 + 24) & 0xFFFFFFFF, ord($__astroCompiler_M[$t34]), unpack('V', $__astroCompiler_M, $t35)[1]);
break 2;
} while (false);
do {
$t36 = ($l5 === $l9);
if ($t36) { break 1; }
$t37 = $l3 + 48; $t38 = $l9; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 40; $t40 = ($l4 + 16) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l12; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l12 + 4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = C4636::f4636(unpack('V', $__astroCompiler_M, $t41)[1], unpack('V', $__astroCompiler_M, $t42)[1]);
C3547::f3547($l0, $l2, $t43);
C3922::f3922(($l3 + 40) & 0xFFFFFFFF);
break 4;
} while (false);
$t44 = $l12 + 4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l11 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l12; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l10 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l12 + 12; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l13 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l3 + 56; $t48 = $l13; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l12 + 8; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$l12 = ord($__astroCompiler_M[$t49]);
$t50 = $l3 + 52; $t51 = $l12; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
do {
do {
$t52 = C6182::f6182(($l3 + 52) & 0xFFFFFFFF);
$t53 = $t52; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$l14 = ord($__astroCompiler_M[$t53]);
$l15 = ($l14 + 4294967273) & 0xFFFFFFFF;
$t54 = ($l15 > 27);
if ($t54) { break 1; }
$t55 = ((1 << ($l15 & 31)) & 0xFFFFFFFF) & 234881025;
if ($t55) { break 2; }
} while (false);
do {
$t56 = ($l14 + 4294967289) & 0xFFFFFFFF;
if ($t56 === 0) { break 2; } elseif ($t56 === 1) { break 1; } elseif ($t56 === 2) { break 1; } elseif ($t56 === 3) { break 2; } else { break 1; }
} while (false);
C6306::f6306(($l3 + 8) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$t57 = $l3 + 8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l3 + 12; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = C4638::f4638(unpack('V', $__astroCompiler_M, $t57)[1], unpack('V', $__astroCompiler_M, $t58)[1]);
C3573::f3573($l8, $t59);
} while (false);
C4168::f4168($l3, $l12, $l13, $l2);
$t60 = $l2 + 544; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l3; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = $l3 + 4; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = C2779::f2779(unpack('V', $__astroCompiler_M, $t60)[1], $l10, $l11, ord($__astroCompiler_M[$t61]), unpack('V', $__astroCompiler_M, $t62)[1]);
$l10 = $t63;
$t64 = C3687::f3687($l7, $l1);
$l11 = $t64;
$t65 = ($l11 === 0);
if ($t65) { break 1; }
$t66 = $l11; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l11 + 4; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = C3605::f3605(unpack('V', $__astroCompiler_M, $t66)[1], unpack('V', $__astroCompiler_M, $t67)[1]);
C3573::f3573($l8, $t68);
} while (false);
$l4 = ($l4 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
