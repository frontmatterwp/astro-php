<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11423 {
public static function f11423($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l5;
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t2 = $l4 + 56; $t3 = 0; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l4 + 48; $t5 = 0; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l4 + 32; $t7 = 0; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l4 + 8; $t9 = 7816392313619706465; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l4; $t11 = 8317987319222330741; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l1 + 16; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l9 = unpack('P', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 40; $t14 = $l9; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l4 + 24; $t16 = $l9 ^ 8387220255154660723; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l4 + 16; $t18 = $l9 ^ 7237128888997146499; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l4 + 56; $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l6 = $l3 & 4294967288;
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l7 >= $l6);
if ($t21) { break 2; }
$t22 = $l4 + 24; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = (($l2 + $l7) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$l9 = unpack('P', $__astroCompiler_M, $t23)[1];
$t24 = $l4 + 24; $t25 = (unpack('P', $__astroCompiler_M, $t22)[1]) ^ $l9; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
C994::f994($l4);
$t26 = $l4; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l4; $t28 = $l9 ^ (unpack('P', $__astroCompiler_M, $t26)[1]); if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 4;
do {
do {
$l8 = $l3 & 7;
$t29 = ($l8 >= 4);
if ($t29) { break 1; }
$l9 = 0;
$l6 = 0;
break 2;
} while (false);
$t30 = (($l2 + $l7) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l9 = unpack('V', $__astroCompiler_M, $t30)[1];
} while (false);
do {
$t31 = (($l6 | 1) >= $l8);
if ($t31) { break 1; }
$t32 = (((($l2 + $l6) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 2 > $__astroCompiler_N) __oob($t32);
$l9 = (((ord($__astroCompiler_M[$t32]) | (ord($__astroCompiler_M[$t32 + 1]) << 8))) << (((($l6 << (3 & 31)) & 0xFFFFFFFF)) & 63)) | $l9;
$l6 = $l6 | 2;
} while (false);
do {
$t33 = ($l6 >= $l8);
if ($t33) { break 1; }
$t34 = (((($l2 + $l6) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l9 = ((ord($__astroCompiler_M[$t34])) << (((($l6 << (3 & 31)) & 0xFFFFFFFF)) & 63)) | $l9;
} while (false);
$t35 = $l4 + 60; $t36 = $l8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l4 + 56; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l10 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 48; $t39 = $l9; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$l9 = __add64(($l10 << (56 & 63)), $l9);
$t40 = $l4 + 24; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l4 + 24; $t42 = $l9 ^ (unpack('P', $__astroCompiler_M, $t40)[1]); if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
C994::f994($l4);
$t43 = $l4; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l4; $t45 = (unpack('P', $__astroCompiler_M, $t43)[1]) ^ $l9; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l4 + 8; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l4 + 8; $t48 = (unpack('P', $__astroCompiler_M, $t46)[1]) ^ 238; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
C1201::f1201($l4);
$t49 = $l4 + 16; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$l9 = unpack('P', $__astroCompiler_M, $t49)[1];
$t50 = $l4 + 16; $t51 = $l9 ^ 221; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l4 + 24; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$l10 = unpack('P', $__astroCompiler_M, $t52)[1];
$t53 = $l4 + 8; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$l11 = unpack('P', $__astroCompiler_M, $t53)[1];
$t54 = $l4; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$l12 = unpack('P', $__astroCompiler_M, $t54)[1];
C1201::f1201($l4);
$t55 = $l1 + 12; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l7 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = ($l7 === 0);
if ($t56) { break 2; }
$t57 = $l1 + 8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l9 = (($l12 ^ $l11) ^ $l10) ^ $l9;
$l6 = ((unpack('V', $__astroCompiler_M, $t58)[1]) + (((__remu((((__shru64($l9, 32)) & 0xFFFFFFFF)), $l5)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t59 = $l6 + 4; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l4 + 16; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l4; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l4 + 8; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l4 + 24; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l6; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l7 = ((unpack('V', $__astroCompiler_M, $t57)[1]) + (__mul32((__remu((((((unpack('V', $__astroCompiler_M, $t59)[1]) + ((((((unpack('P', $__astroCompiler_M, $t60)[1]) ^ (unpack('P', $__astroCompiler_M, $t61)[1])) ^ (unpack('P', $__astroCompiler_M, $t62)[1])) ^ (unpack('P', $__astroCompiler_M, $t63)[1])) & 0xFFFFFFFF))) & 0xFFFFFFFF) + (__mul32((unpack('V', $__astroCompiler_M, $t64)[1]), (($l9 & 0xFFFFFFFF))))) & 0xFFFFFFFF), $l7)), 12))) & 0xFFFFFFFF;
$t65 = $l7; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l7 + 4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = C716::f716(unpack('V', $__astroCompiler_M, $t65)[1], unpack('V', $__astroCompiler_M, $t66)[1], $l2, $l3);
$l2 = ($t67) ? $l7 : 0;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
} while (false);
$t68 = $l0 + 4; $t69 = $l7; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0; $t71 = $l2; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
C11820::f11820(1228172);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
