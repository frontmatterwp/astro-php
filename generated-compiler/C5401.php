<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5401 {
public static function f5401($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0; $t2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 1) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
C5402::f5402($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t3 = $l1 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 1; }
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0; $t7 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 8; $t10 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
$t11 = $l0 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 4; $t13 = ((unpack('V', $__astroCompiler_M, $t11)[1]) + 1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
do {
$t14 = $l1 + 52; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l3 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l3 === 0);
if ($t15) { break 1; }
C5403::f5403($l0, $l3);
} while (false);
do {
$t16 = $l1 + 56; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) === 255);
if ($t17) { break 1; }
C5404::f5404($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t18 = $l1 + 64; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l3 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l3 === 0);
if ($t19) { break 1; }
C5405::f5405($l0, $l3);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t20)[1]), 24);
$t21 = $l2 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = unpack('V', $__astroCompiler_M, $t21)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t22 = ($l4 === 0);
if ($t22) { break 1; }
$t23 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l0; $t25 = ((unpack('V', $__astroCompiler_M, $t23)[1]) + 1) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C5406::f5406($l0, ($l3 + 8) & 0xFFFFFFFF);
$t26 = $l3 + 16; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l5 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l5 === 0);
if ($t27) { break 2; }
C5405::f5405($l0, $l5);
break 2;
} while (false);
$t28 = $l0; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l0; $t30 = ((unpack('V', $__astroCompiler_M, $t28)[1]) + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 84; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C5931::f5931($l2, ((unpack('V', $__astroCompiler_M, $t31)[1]) + 8) & 0xFFFFFFFF);
$t32 = $l2 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l5 = ((unpack('V', $__astroCompiler_M, $t32)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t33 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l3 = unpack('V', $__astroCompiler_M, $t33)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t34 = ($l5 === 0);
if ($t34) { break 1; }
$t35 = $l3 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l4 = unpack('V', $__astroCompiler_M, $t35)[1];
do {
do {
do {
do {
do {
$t36 = $l3; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = ord($__astroCompiler_M[$t36]);
if ($t37 === 0) { break 1; } elseif ($t37 === 1) { break 2; } elseif ($t37 === 2) { break 3; } elseif ($t37 === 3) { break 4; } elseif ($t37 === 4) { break 5; } else { break 1; }
} while (false);
$t38 = $l0; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l0; $t40 = ((unpack('V', $__astroCompiler_M, $t38)[1]) + 1) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 4; $t43 = ((unpack('V', $__astroCompiler_M, $t41)[1]) + 1) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
C5407::f5407($l0, ($l4 + 8) & 0xFFFFFFFF);
break 6;
} while (false);
$t44 = $l0; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l0; $t46 = ((unpack('V', $__astroCompiler_M, $t44)[1]) + 1) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
C5402::f5402($l0, ($l4 + 8) & 0xFFFFFFFF);
C5408::f5408($l0, ($l4 + 24) & 0xFFFFFFFF);
$t47 = $l4 + 32; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C5409::f5409($l0, unpack('V', $__astroCompiler_M, $t47)[1], $l0);
break 5;
} while (false);
$t48 = $l0; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l0; $t50 = ((unpack('V', $__astroCompiler_M, $t48)[1]) + 1) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
C5402::f5402($l0, ($l4 + 8) & 0xFFFFFFFF);
C5408::f5408($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t51 = $l4 + 32; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l1 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l1 === 0);
if ($t52) { break 1; }
C5410::f5410($l0, $l1);
} while (false);
$t53 = $l4 + 36; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$t54 = ((ord($__astroCompiler_M[$t53])) === 255);
if ($t54) { break 4; }
C5404::f5404($l0, ($l4 + 36) & 0xFFFFFFFF);
break 4;
} while (false);
$t55 = $l0; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l0; $t57 = ((unpack('V', $__astroCompiler_M, $t55)[1]) + 1) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
C5402::f5402($l0, ($l4 + 8) & 0xFFFFFFFF);
C5408::f5408($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t58 = $l4 + 32; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l1 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = ($l1 === 0);
if ($t59) { break 1; }
C5410::f5410($l0, $l1);
} while (false);
$t60 = $l4 + 36; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$t61 = ((ord($__astroCompiler_M[$t60])) === 255);
if ($t61) { break 3; }
C5404::f5404($l0, ($l4 + 36) & 0xFFFFFFFF);
break 3;
} while (false);
C5411::f5411($l0, $l4);
break 2;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
