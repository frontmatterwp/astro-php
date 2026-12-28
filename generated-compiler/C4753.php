<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4753 {
public static function f4753($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 33; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 0);
if ($t2) { break 1; }
C4754::f4754($l1);
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139770, 5);
C4748::f4748($l1);
} while (false);
do {
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l4 === 0);
if ($t6) { break 1; }
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
C4755::f4755($l4, $l1, ord($__astroCompiler_M[$t8]));
} while (false);
do {
do {
do {
do {
do {
$t9 = $l1 + 217; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 1);
if ($t10) { break 1; }
$t11 = $l3 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) !== 1);
if ($t13) { break 1; }
$t14 = $l4 + 24; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = unpack('V', $__astroCompiler_M, $t14)[1];
if ($t15) { break 1; }
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = unpack('V', $__astroCompiler_M, $t16)[1];
if ($t17) { break 1; }
$t18 = $l3 + 16; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = unpack('V', $__astroCompiler_M, $t18)[1];
if ($t19) { break 1; }
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$t20 = $l2 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ((unpack('V', $__astroCompiler_M, $t20)[1]) === 0);
if ($t21) { break 3; }
$t22 = $l2 + 16; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l4 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = C2729::f2729(($l4 + 8) & 0xFFFFFFFF);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$t25 = $l4 + 45; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) !== 255);
if ($t26) { break 1; }
$t27 = $l4 + 46; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ord($__astroCompiler_M[$t27]);
if ($t28) { break 1; }
$t29 = $l4 + 47; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = ord($__astroCompiler_M[$t29]);
if ($t30) { break 1; }
$t31 = $l4 + 24; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ord($__astroCompiler_M[$t31]);
if ($t32) { break 1; }
$t33 = $l4 + 32; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = unpack('V', $__astroCompiler_M, $t33)[1];
if ($t34) { break 1; }
$t35 = $l4 + 36; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((unpack('V', $__astroCompiler_M, $t35)[1]) === 0);
if ($t36) { break 2; }
} while (false);
$t37 = $l0 + 4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l0 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l2 + 28; $t39 = $l0; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 24; $t41 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 3;
} while (false);
$t42 = $l4 + 44; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$l4 = ord($__astroCompiler_M[$t42]);
$t43 = $l0 + 4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l0 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l2 + 28; $t45 = $l0; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l2 + 24; $t47 = $l3; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l4;
if ($t48) { break 2; }
C4737::f4737(($l2 + 24) & 0xFFFFFFFF, $l1);
break 3;
} while (false);
C11779::f11779(0, 0, 1139776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 40);
C4737::f4737(($l2 + 24) & 0xFFFFFFFF, $l1);
C4747::f4747($l4, 41);
} while (false);
do {
$t49 = $l3 + 16; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = ((unpack('V', $__astroCompiler_M, $t49)[1]) === 0);
if ($t50) { break 1; }
C4756::f4756($l1);
C4748::f4748($l1);
$t51 = $l3 + 16; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l0; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t51)[1]) + 8) & 0xFFFFFFFF, $l1, ord($__astroCompiler_M[$t52]));
} while (false);
C4748::f4748($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139792, 2);
C4748::f4748($l1);
$t53 = $l3 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l4 = unpack('V', $__astroCompiler_M, $t53)[1];
do {
do {
$t54 = $l3 + 32; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$t55 = ord($__astroCompiler_M[$t54]);
if ($t55) { break 1; }
$t56 = $l0; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
C4758::f4758($l4, $l1, ord($__astroCompiler_M[$t56]));
break 2;
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t57 = $l2 + 12; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = ((unpack('V', $__astroCompiler_M, $t57)[1]) === 0);
if ($t58) { break 1; }
$t59 = $l2 + 8; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l3 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = ($l3 === 0);
if ($t60) { break 1; }
$t61 = $l3; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = ((ord($__astroCompiler_M[$t61])) !== 6);
if ($t62) { break 1; }
$t63 = $l1 + 168; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l1 + 384; $t65 = unpack('V', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l3 + 4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l0; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
C4759::f4759(((unpack('V', $__astroCompiler_M, $t66)[1]) + 8) & 0xFFFFFFFF, $l1, 1, ord($__astroCompiler_M[$t67]));
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
