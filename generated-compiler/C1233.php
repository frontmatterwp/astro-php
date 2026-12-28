<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1233 {
public static function f1233($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 16; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
$t3 = ($l2 < $l3);
if ($t3) { break 1; }
do {
do {
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$l3 = (($l3 < 8)) ? $l3 : (__mul32(((($l3 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t5 = ($l2 <= ($l3 >> (1 & 31)));
if ($t5) { break 1; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
C1223::f1223(($l5 + 48) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, (($l2 > $l3)) ? $l2 : $l3, $l4);
$t6 = $l5 + 56; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l5 + 52; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l5 + 48; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l4 === 0);
if ($t9) { break 4; }
$t10 = $l5 + 68; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l5 + 40; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l5 + 60; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l5 + 32; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l5 + 28; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 24; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 20; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l2 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l2; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('P', $__astroCompiler_M, $t23)[1];
$t24 = $l1 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l5 + 64; $t26 = $l2; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 60; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l5 + 56; $t30 = 0; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l5 + 48; $t32 = ($l7 ^ -1) & -9187201950435737472; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$l6 = ($l5 + 32) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t33 = ($l3 === 0);
if ($t33) { break 2; }
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l5 + 8) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
$t34 = $l5 + 8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = (unpack('V', $__astroCompiler_M, $t34)[1]) & 1;
if ($t35) { break 2; }
$t36 = $l5 + 64; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l3 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l5 + 64; $t38 = ($l3 + 8) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l5 + 56; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l5 + 56; $t41 = ((unpack('V', $__astroCompiler_M, $t39)[1]) + 8) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 8; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l5 + 48; $t44 = ((unpack('P', $__astroCompiler_M, $t42)[1]) ^ -1) & -9187201950435737472; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = $l5 + 12; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l2 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l5 + 60; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l3 = ((unpack('V', $__astroCompiler_M, $t46)[1]) + 4294967295) & 0xFFFFFFFF;
$t47 = $l5 + 60; $t48 = $l3; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l5 + 56; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l2 = ($l2 + (unpack('V', $__astroCompiler_M, $t49)[1])) & 0xFFFFFFFF;
$t50 = C1234::f1234(($l5 + 16) & 0xFFFFFFFF, $l1, $l2);
$t51 = C1228::f1228($l6, $t50);
$l4 = $t51;
$t52 = $l5 + 32; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l1; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = (((((unpack('V', $__astroCompiler_M, $t53)[1]) - (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = (((((unpack('V', $__astroCompiler_M, $t52)[1]) - (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); $t56 = unpack('V', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t57 = $l1 + 12; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l3 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l5 + 44; $t59 = $l3; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l5 + 40; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l5 + 40; $t62 = ((unpack('V', $__astroCompiler_M, $t60)[1]) - $l3) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C123::f123($l1, $l6);
C1224::f1224(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
C1225::f1225($l1, ($l5 + 16) & 0xFFFFFFFF, 1094856);
} while (false);
$l2 = 4294967295;
break 2;
} while (false);
C11416::f11416($l5, $l4);
$t63 = $l5 + 4; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l3 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = $l5; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l2 = unpack('V', $__astroCompiler_M, $t64)[1];
} while (false);
$t65 = $l0 + 4; $t66 = $l3; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0; $t68 = $l2; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
