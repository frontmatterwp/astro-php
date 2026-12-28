<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2478 {
public static function f2478($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l6 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l4 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l7 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l8 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l9 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l4 === $l9);
if ($t4) { break 2; }
$l10 = ($l4 + 20) & 0xFFFFFFFF;
$t5 = $l1 + 4; $t6 = $l10; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = (($l4 + 16) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l11 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = (($l4 + 12) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l12 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = (($l4 + 8) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l13 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = (($l4 + 4) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l14 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l15 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l7 + 352; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C2507::f2507(($l6 + 88) & 0xFFFFFFFF, 1098994, 7, unpack('V', $__astroCompiler_M, $t13)[1]);
C2508::f2508(($l6 + 32) & 0xFFFFFFFF, $l7, 0, 0, ($l6 + 88) & 0xFFFFFFFF, $l15, 1);
$t14 = $l6 + 36; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l15 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l7 + 352; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C1105::f1105(($l6 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t15)[1], 0, 0, $l4, $l14);
$t16 = $l7 + 352; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l6 + 28; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C1154::f1154(($l6 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t16)[1], 5, unpack('V', $__astroCompiler_M, $t17)[1]);
$t18 = $l6 + 96; $t19 = $l13; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l6 + 88; $t21 = $l12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l6 + 100; $t23 = ($l12 + (__mul32($l11, 24))) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l6 + 92; $t25 = $l12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = ($l11 === 0);
if ($t26) { break 3; }
$t27 = $l6 + 92; $t28 = ($l12 + 24) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = unpack('V', $__astroCompiler_M, $t29)[1];
if ($t30) { break 3; }
$t31 = $l12 + 12; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l6 + 64; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l12 + 4; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l6 + 56; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
C1432::f1432(($l6 + 88) & 0xFFFFFFFF);
C1074::f1074(($l6 + 16) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, $l7);
$t37 = $l6 + 20; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l4 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l7 + 352; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
C1096::f1096(($l6 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t38)[1], 0, 0, 7, $l15, ($l6 + 40) & 0xFFFFFFFF);
$t39 = $l6 + 12; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l12 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l6 + 96; $t41 = 0; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$t42 = $l6 + 88; $t43 = 0; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l6 + 120; $t45 = 0; if ($t44 < 0 || $t44 + 2 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255);
$t46 = $l6 + 116; $t47 = 4294967295; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l6 + 112; $t49 = $l12; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l6 + 108; $t51 = 15; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l6 + 104; $t53 = 0; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l6 + 100; $t55 = $l4; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l7 + 352; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
C1153::f1153(($l6 + 72) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t56)[1], ($l6 + 88) & 0xFFFFFFFF);
$t57 = $l7 + 352; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = C2509::f2509(unpack('V', $__astroCompiler_M, $t57)[1], 0, 0, 0, ($l6 + 72) & 0xFFFFFFFF);
$t59 = (($l3 + 4) & 0xFFFFFFFF); $t60 = $t58; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3; $t62 = 32; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = $l10;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = $l0 + 4; $t64 = $l3; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0; $t66 = $l2; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$__astroCompiler_G0 = ($l6 + 128) & 0xFFFFFFFF;
return;
} while (false);
C1527::f1527(($l6 + 88) & 0xFFFFFFFF);
C11753::f11753(1094512, 40, 1107448);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
