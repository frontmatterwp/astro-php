<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5869 {
public static function f5869($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l1 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
$t0 = $l0 + 116; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C7115::f7115(unpack('V', $__astroCompiler_M, $t0)[1]);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 116; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4) { break 1; }
$l2 = ($l0 + 120) & 0xFFFFFFFF;
$t5 = C5776::f5776($l2, 4294967295);
$l3 = $t5;
$t6 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('P', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 40; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 32; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 28; $t15 = ((($l4 + $l5) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 24; $t17 = ($l4 + 8) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 16; $t19 = ($l8 ^ -1) & -9187201950435737472; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5870::f5870(($l1 + 8) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ((unpack('V', $__astroCompiler_M, $t20)[1]) === 0);
if ($t21) { break 2; }
$t22 = $l1 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = (unpack('V', $__astroCompiler_M, $t22)[1]); if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = C5753::f5753($l2, $l5);
$l4 = $t24;
$l3 = $l4 & 43;
$t25 = (($l4 & 64) === 0);
if ($t25) { continue 1; }
$t26 = ($l3 === 0);
if ($t26) { continue 1; }
C5664::f5664($l1, $l2, $l5);
$t27 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = ($l3 < 2);
if ($t29) { continue 1; }
$t30 = $l0 + 200; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l6 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l6 + 16; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l7 = unpack('V', $__astroCompiler_M, $t31)[1];
$l5 = $l5 ^ 4294967295;
$t32 = ($l7 <= $l5);
if ($t32) { break 3; }
$t33 = $l6 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l5 = ((unpack('V', $__astroCompiler_M, $t33)[1]) + (__mul32($l5, 12))) & 0xFFFFFFFF;
$t34 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l5 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l4 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l4 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l4 = ($l4 + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t38 = (($l4 + 4294967284) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = (($l4 + 4294967288) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = C5647::f5647(unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1], unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1]);
C5648::f5648($l0, $t40);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l1 + 48) & 0xFFFFFFFF;
return;
} while (false);
C11779::f11779($l5, $l7, 1149192);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
