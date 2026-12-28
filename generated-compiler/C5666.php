<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5666 {
public static function f5666($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l16 = 0;
$l6 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 36; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l6 + 48; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l6 + 40; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
do {
do {
do {
$l7 = ($l0 + 120) & 0xFFFFFFFF;
$t8 = C5769::f5769($l7, $l1, ($l6 + 40) & 0xFFFFFFFF);
$l8 = $t8;
$t9 = $l8;
if ($t9) { break 1; }
$t10 = $l0 + 44; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 0);
if ($t11) { break 2; }
$t12 = C736::f736(($l0 + 48) & 0xFFFFFFFF, ($l6 + 36) & 0xFFFFFFFF);
$l14 = $t12;
$l15 = __mul64((__shru64($l14, 25)), 72340172838076673);
$t13 = $l0 + 36; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$l8 = $l9 & (($l14 & 0xFFFFFFFF));
$t14 = $l0 + 32; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l10 = unpack('V', $__astroCompiler_M, $t14)[1];
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = (($l10 + $l8) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l16 = unpack('P', $__astroCompiler_M, $t15)[1];
$l14 = $l16 ^ $l15;
$l14 = (($l14 ^ -1) & (__add64($l14, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = (int)(($l14 === 0));
$t16 = $l12;
if ($t16) { break 2; }
$l13 = ((((((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31)) + $l8) & 0xFFFFFFFF) & $l9;
$t17 = (((($l10 + (__mul32(((0 - $l13) & 0xFFFFFFFF), 20))) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ($l1 === (unpack('V', $__astroCompiler_M, $t17)[1]));
if ($t18) { break 3; }
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = ((($l16 & ($l16 << (1 & 63))) & -9187201950435737472) === 0);
if ($t19) { break 2; }
} while (false);
$l8 = 0;
$t20 = $l12;
if ($t20) { break 5; }
$l1 = ($l10 + (__mul32(((0 - $l13) & 0xFFFFFFFF), 20))) & 0xFFFFFFFF;
$t21 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 5; }
$t23 = $l4 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l8 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l4 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l10 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l6 + 52; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = (($l1 + 4294967284) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l9 = unpack('V', $__astroCompiler_M, $t27)[1];
$l10 = $l8 ^ (__rotl32($l10, 16));
$l8 = $l9 & $l10;
$l15 = __mul64((($l10 >> (25 & 31))), 72340172838076673);
$t28 = $l6 + 56; $t29 = ($l6 + 52) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l1 = ((($l12) ? 0 : $l1) + 4294967280) & 0xFFFFFFFF;
$t30 = $l6 + 60; $t31 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l1 = unpack('V', $__astroCompiler_M, $t32)[1];
$l12 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t33 = (($l1 + $l8) & 0xFFFFFFFF); if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$l16 = unpack('P', $__astroCompiler_M, $t33)[1];
$l14 = $l16 ^ $l15;
$t34 = $l6 + 40; $t35 = (($l14 ^ -1) & (__add64($l14, -72340172838076673))) & -9187201950435737472; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l6 + 24) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
$t36 = $l6 + 24; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ((unpack('V', $__astroCompiler_M, $t36)[1]) !== 1);
if ($t37) { break 2; }
$t38 = $l6 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l10 = (((unpack('V', $__astroCompiler_M, $t38)[1]) + $l8) & 0xFFFFFFFF) & $l9;
$t39 = C5330::f5330(($l6 + 56) & 0xFFFFFFFF, $l10);
$t40 = ($t39 === 0);
if ($t40) { continue 1; }
break;
}
$t41 = (((($l1 - (($l10 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l8 = unpack('V', $__astroCompiler_M, $t41)[1];
break 5;
} while (false);
$t42 = ((($l16 & ($l16 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t42) { break 5; }
$l12 = ($l12 + 8) & 0xFFFFFFFF;
$l8 = (($l8 + $l12) & 0xFFFFFFFF) & $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l8 = (($l8 + $l11) & 0xFFFFFFFF) & $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t43 = C5753::f5753($l7, $l8);
$t44 = (($t43 & 32) === 0);
if ($t44) { break 1; }
$t45 = C5706::f5706($l7, $l8);
C5690::f5690(($l6 + 16) & 0xFFFFFFFF, ($l0 + 204) & 0xFFFFFFFF, $t45);
$t46 = $l6 + 16; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = ((ord($__astroCompiler_M[$t46])) !== 68);
if ($t47) { break 1; }
$t48 = $l6 + 20; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l1 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l1 === 0);
if ($t49) { break 1; }
$t50 = C6198::f6198($l1);
$t51 = $t50;
if ($t51) { break 2; }
} while (false);
$t52 = C5753::f5753($l7, $l8);
$t53 = (($t52 & $l5) === 0);
if ($t53) { break 2; }
C5751::f5751(($l6 + 8) & 0xFFFFFFFF, $l7, $l8);
$t54 = $l4; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l4 + 4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l6 + 8; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l6 + 12; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = C5647::f5647(unpack('V', $__astroCompiler_M, $t54)[1], unpack('V', $__astroCompiler_M, $t55)[1], unpack('V', $__astroCompiler_M, $t56)[1], unpack('V', $__astroCompiler_M, $t57)[1], $l2, $l3);
C5648::f5648($l0, $t58);
break 2;
} while (false);
$l8 = 0;
} while (false);
$__astroCompiler_G0 = ($l6 + 64) & 0xFFFFFFFF;
return $l8;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
