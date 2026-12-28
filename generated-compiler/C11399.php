<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11399 {
public static function f11399($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 12; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
do {
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l5;
if ($t5) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t6 = $l4 + 72; $t7 = 0; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l4 + 64; $t9 = 0; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l4 + 48; $t11 = 0; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l4 + 24; $t13 = 7816392313619706465; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l4 + 16; $t15 = 8317987319222330741; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l1 + 16; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('P', $__astroCompiler_M, $t16)[1];
$t17 = $l4 + 56; $t18 = $l8; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l4 + 40; $t20 = $l8 ^ 8387220255154660723; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l4 + 32; $t22 = $l8 ^ 7237128888997146499; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l4 + 72; $t24 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l7 = $l3 & 4294967288;
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l6 >= $l7);
if ($t25) { break 2; }
$t26 = $l4 + 40; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = (($l2 + $l6) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$l8 = unpack('P', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 40; $t29 = (unpack('P', $__astroCompiler_M, $t26)[1]) ^ $l8; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
C994::f994(($l4 + 16) & 0xFFFFFFFF);
$t30 = $l4 + 16; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l4 + 16; $t32 = $l8 ^ (unpack('P', $__astroCompiler_M, $t30)[1]); if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 4;
do {
do {
$l3 = $l3 & 7;
$t33 = ($l3 >= 4);
if ($t33) { break 1; }
$l8 = 0;
$l7 = 0;
break 2;
} while (false);
$t34 = (($l2 + $l6) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l8 = unpack('V', $__astroCompiler_M, $t34)[1];
} while (false);
do {
$t35 = (($l7 | 1) >= $l3);
if ($t35) { break 1; }
$t36 = (((($l2 + $l7) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 2 > $__astroCompiler_N) __oob($t36);
$l8 = (((ord($__astroCompiler_M[$t36]) | (ord($__astroCompiler_M[$t36 + 1]) << 8))) << (((($l7 << (3 & 31)) & 0xFFFFFFFF)) & 63)) | $l8;
$l7 = $l7 | 2;
} while (false);
do {
$t37 = ($l7 >= $l3);
if ($t37) { break 1; }
$t38 = (((($l2 + $l7) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$l8 = ((ord($__astroCompiler_M[$t38])) << (((($l7 << (3 & 31)) & 0xFFFFFFFF)) & 63)) | $l8;
} while (false);
$t39 = $l4 + 76; $t40 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l4 + 72; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l9 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l4 + 64; $t43 = $l8; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$l8 = __add64(($l9 << (56 & 63)), $l8);
$t44 = $l4 + 40; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l4 + 40; $t46 = $l8 ^ (unpack('P', $__astroCompiler_M, $t44)[1]); if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
C994::f994(($l4 + 16) & 0xFFFFFFFF);
$t47 = $l4 + 16; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l4 + 16; $t49 = (unpack('P', $__astroCompiler_M, $t47)[1]) ^ $l8; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l4 + 24; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l4 + 24; $t52 = (unpack('P', $__astroCompiler_M, $t50)[1]) ^ 238; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
C1201::f1201(($l4 + 16) & 0xFFFFFFFF);
$t53 = $l4 + 32; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$l8 = unpack('P', $__astroCompiler_M, $t53)[1];
$t54 = $l4 + 32; $t55 = $l8 ^ 221; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l4 + 40; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$l9 = unpack('P', $__astroCompiler_M, $t56)[1];
$t57 = $l4 + 24; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$l10 = unpack('P', $__astroCompiler_M, $t57)[1];
$t58 = $l4 + 16; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$l11 = unpack('P', $__astroCompiler_M, $t58)[1];
C1201::f1201(($l4 + 16) & 0xFFFFFFFF);
$t59 = $l1 + 12; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l6 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = ($l6 === 0);
if ($t60) { break 2; }
$t61 = $l1 + 8; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l1; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l8 = (($l11 ^ $l10) ^ $l9) ^ $l8;
$l2 = ((unpack('V', $__astroCompiler_M, $t62)[1]) + (((__remu((((__shru64($l8, 32)) & 0xFFFFFFFF)), $l5)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t63 = $l2 + 4; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l4 + 32; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l4 + 16; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l4 + 24; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l4 + 40; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l2; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l2 = ((unpack('V', $__astroCompiler_M, $t61)[1]) + (((__remu((((((unpack('V', $__astroCompiler_M, $t63)[1]) + ((((((unpack('P', $__astroCompiler_M, $t64)[1]) ^ (unpack('P', $__astroCompiler_M, $t65)[1])) ^ (unpack('P', $__astroCompiler_M, $t66)[1])) ^ (unpack('P', $__astroCompiler_M, $t67)[1])) & 0xFFFFFFFF))) & 0xFFFFFFFF) + (__mul32((unpack('V', $__astroCompiler_M, $t68)[1]), (($l8 & 0xFFFFFFFF))))) & 0xFFFFFFFF), $l6)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t69 = $l2; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l4 + 16; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = C11400::f11400(($l4 + 16) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$l6 = ($t72) ? $l2 : 0;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$t73 = $l0 + 4; $t74 = $l2; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0; $t76 = $l6; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
C11820::f11820(1221704);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
