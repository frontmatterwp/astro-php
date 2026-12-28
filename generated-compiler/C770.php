<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C770 {
public static function f770($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 864) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5931::f5931(($l2 + 32) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t0 = $l2 + 32; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 36; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C771::f771($l0, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1083672, 5);
do {
$t2 = $l1 + 32; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
C11382::f11382($l3, 1082335, 1);
$t4 = $l1 + 32; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 36; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C11382::f11382($l3, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
} while (false);
do {
$t6 = $l1 + 56; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) === 255);
if ($t7) { break 1; }
C11382::f11382($l3, 1083677, 9);
C772::f772($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
C11382::f11382($l3, 1083686, 3);
$t8 = $l1 + 84; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C5931::f5931(($l2 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF);
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 28; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = ($l1 + (((unpack('V', $__astroCompiler_M, $t10)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l1 === $l4);
if ($t11) { break 2; }
$l5 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
$t12 = $l1; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ord($__astroCompiler_M[$t12]);
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 3; } elseif ($t13 === 2) { break 4; } elseif ($t13 === 3) { break 1; } elseif ($t13 === 4) { break 1; } else { break 2; }
} while (false);
C4846::f4846(($l2 + 56) & 0xFFFFFFFF);
C4775::f4775($l1, ($l2 + 56) & 0xFFFFFFFF, 4);
__copy($__astroCompiler_M, ($l2 + 460) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF, 404);
C4843::f4843(($l2 + 44) & 0xFFFFFFFF, ($l2 + 460) & 0xFFFFFFFF);
$t14 = $l2 + 48; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 52; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C11382::f11382($l3, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
C11382::f11382($l3, 1083929, 1);
C20::f20(($l2 + 44) & 0xFFFFFFFF);
$l1 = $l5;
continue 4;
} while (false);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1]);
C11382::f11382($l3, 1083903, 9);
C5931::f5931($l2, ($l1 + 8) & 0xFFFFFFFF);
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = ((unpack('V', $__astroCompiler_M, $t19)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l6 = unpack('V', $__astroCompiler_M, $t20)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l1 === 0);
if ($t21) { break 2; }
C774::f774($l0, $l6);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11382::f11382($l3, 1083912, 2);
$l1 = $l5;
continue 3;
} while (false);
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t23)[1], unpack('V', $__astroCompiler_M, $t24)[1]);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C771::f771($l0, unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1]);
do {
$t27 = $l1 + 43; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((ord($__astroCompiler_M[$t27])) === 0);
if ($t28) { break 1; }
C11382::f11382($l3, 1083914, 7);
} while (false);
$l6 = 1083921;
do {
do {
do {
$t29 = $l1 + 41; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = ord($__astroCompiler_M[$t29]);
if ($t30 === 0) { break 3; } elseif ($t30 === 1) { break 3; } elseif ($t30 === 2) { break 2; } elseif ($t30 === 3) { break 1; } else { break 3; }
} while (false);
$l6 = 1083925;
} while (false);
C11382::f11382($l3, $l6, 4);
} while (false);
do {
$t31 = $l1 + 32; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l6 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l6 + 66; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t32])) === 0);
if ($t33) { break 1; }
C11382::f11382($l3, 1083690, 6);
$t34 = $l1 + 32; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l6 = unpack('V', $__astroCompiler_M, $t34)[1];
} while (false);
do {
$t35 = $l6 + 65; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = ((ord($__astroCompiler_M[$t35])) !== 1);
if ($t36) { break 1; }
C11382::f11382($l3, 1083704, 1);
} while (false);
do {
$t37 = $l1 + 42; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = ((ord($__astroCompiler_M[$t37])) !== 1);
if ($t38) { break 1; }
C11382::f11382($l3, 1083709, 1);
} while (false);
C254::f254(($l2 + 460) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t39 = $l2 + 464; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l2 + 468; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
C11382::f11382($l3, unpack('V', $__astroCompiler_M, $t39)[1], unpack('V', $__astroCompiler_M, $t40)[1]);
do {
$t41 = $l1 + 42; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = ((ord($__astroCompiler_M[$t41])) !== 1);
if ($t42) { break 1; }
C11382::f11382($l3, 1083710, 1);
} while (false);
C11382::f11382($l3, 1083705, 1);
$t43 = $l1 + 32; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = (unpack('V', $__astroCompiler_M, $t43)[1]) + 44; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C775::f775($l0, unpack('V', $__astroCompiler_M, $t44)[1]);
C11382::f11382($l3, 1083706, 2);
do {
$t45 = $l1 + 32; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = (unpack('V', $__astroCompiler_M, $t45)[1]) + 52; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l1 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = ($l1 === 0);
if ($t47) { break 1; }
C776::f776($l0, $l1);
} while (false);
C11382::f11382($l3, 1083929, 1);
C20::f20(($l2 + 460) & 0xFFFFFFFF);
$l1 = $l5;
continue 2;
} while (false);
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l1 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l1; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l1 + 4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t49)[1], unpack('V', $__astroCompiler_M, $t50)[1]);
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t51 = $l2 + 16; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l2 + 20; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
C771::f771($l0, unpack('V', $__astroCompiler_M, $t51)[1], unpack('V', $__astroCompiler_M, $t52)[1]);
do {
$t53 = $l1 + 50; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$t54 = ((ord($__astroCompiler_M[$t53])) === 0);
if ($t54) { break 1; }
C11382::f11382($l3, 1083914, 7);
} while (false);
do {
$t55 = $l1 + 49; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = ((ord($__astroCompiler_M[$t55])) !== 1);
if ($t56) { break 1; }
C11382::f11382($l3, 1083709, 1);
} while (false);
C254::f254(($l2 + 460) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t57 = $l2 + 464; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l2 + 468; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
C11382::f11382($l3, unpack('V', $__astroCompiler_M, $t57)[1], unpack('V', $__astroCompiler_M, $t58)[1]);
do {
$t59 = $l1 + 49; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$t60 = ((ord($__astroCompiler_M[$t59])) !== 1);
if ($t60) { break 1; }
C11382::f11382($l3, 1083710, 1);
} while (false);
do {
$t61 = $l1 + 36; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = ((ord($__astroCompiler_M[$t61])) === 255);
if ($t62) { break 1; }
C11382::f11382($l3, 1083930, 3);
C772::f772($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
C11382::f11382($l3, 1083933, 2);
C20::f20(($l2 + 460) & 0xFFFFFFFF);
$l1 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11382::f11382($l3, 1083689, 1);
$__astroCompiler_G0 = ($l2 + 864) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
