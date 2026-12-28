<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3958 {
public static function f3958($l0, $l1, $l2, $l3) {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 24; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 20; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l5 = ($l0 + 60) & 0xFFFFFFFF;
$t4 = C3756::f3756($l5, ($l4 + 20) & 0xFFFFFFFF);
$l12 = $t4;
$t5 = $l4 + 28; $t6 = ($l4 + 20) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l6 = ($l0 + 40) & 0xFFFFFFFF;
$t7 = $l4 + 36; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l13 = __shru64($l12, 25);
$l14 = __mul64($l13, 72340172838076673);
$t9 = $l0 + 44; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l7 = unpack('V', $__astroCompiler_M, $t9)[1];
$l8 = $l7 & (($l12 & 0xFFFFFFFF));
$t10 = $l4 + 32; $t11 = ($l4 + 28) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 40; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l9 = unpack('V', $__astroCompiler_M, $t12)[1];
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = (($l9 + $l8) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l15 = unpack('P', $__astroCompiler_M, $t13)[1];
$l16 = $l15 ^ $l14;
$t14 = $l4 + 40; $t15 = (($l16 ^ -1) & (__add64($l16, -72340172838076673))) & -9187201950435737472; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l4 + 8) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF);
$t16 = $l4 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) !== 1);
if ($t17) { break 2; }
$t18 = $l4 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l11 = (((unpack('V', $__astroCompiler_M, $t18)[1]) + $l8) & 0xFFFFFFFF) & $l7;
$t19 = C3932::f3932(($l4 + 32) & 0xFFFFFFFF, $l11);
$t20 = ($t19 === 0);
if ($t20) { continue 1; }
break;
}
$l0 = ((($l9 + (__mul32(((0 - $l11) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t21 = ((($l15 & ($l15 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t21) { break 1; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l8 = (($l8 + $l10) & 0xFFFFFFFF) & $l7;
continue 2;
} while (false);
break;
}
$t22 = $l0 + 32; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = C3712::f3712($l6, $l12);
$l8 = $t23;
do {
$t24 = $l0 + 48; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = unpack('V', $__astroCompiler_M, $t24)[1];
if ($t25) { break 1; }
$t26 = (($l9 + $l8) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = (((ord($__astroCompiler_M[$t26])) & 1) === 0);
if ($t27) { break 1; }
C3705::f3705($l4, $l6, 1, $l5, 1);
$t28 = C3712::f3712($l6, $l12);
$l8 = $t28;
$t29 = $l6; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l9 = unpack('V', $__astroCompiler_M, $t29)[1];
} while (false);
$t30 = (($l9 + $l8) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
C3957::f3957($l6, $l8, ord($__astroCompiler_M[$t30]), ($l13 & 0xFFFFFFFF));
$t31 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l9 = ((unpack('V', $__astroCompiler_M, $t31)[1]) + (__mul32(((0 - $l8) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
$t32 = (($l9 + 4294967292) & 0xFFFFFFFF); $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = (($l9 + 4294967288) & 0xFFFFFFFF); $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$l0 = ($l9 + 4294967280) & 0xFFFFFFFF;
$t36 = $l0; $t37 = 4; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = (($l9 + 4294967276) & 0xFFFFFFFF); $t39 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = (($l9 + 4294967272) & 0xFFFFFFFF); $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
} while (false);
do {
do {
$t42 = $l0 + 4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l9 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l0 + 8; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = ($l9 !== (unpack('V', $__astroCompiler_M, $t43)[1]));
if ($t44) { break 1; }
$t45 = C2741::f2741($l0, $l9, 1);
$t46 = (($t45 & 255) !== 2);
if ($t46) { break 2; }
$t47 = $l0 + 4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l9 = unpack('V', $__astroCompiler_M, $t47)[1];
} while (false);
$t48 = $l0 + 4; $t49 = ($l9 + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l0 = ((unpack('V', $__astroCompiler_M, $t50)[1]) + (__mul32($l9, 20))) & 0xFFFFFFFF;
$t51 = $l3; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l3 + 8; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l3 + 16; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 16; $t59 = unpack('V', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
