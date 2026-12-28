<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3206 {
public static function f3206($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l1 + 64; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = C2650::f2650($l1);
$l4 = $t2;
$t3 = $l1 + 52; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 === 0);
if ($t4) { break 2; }
C2982::f2982(($l3 + 68) & 0xFFFFFFFF, $l0, $l4, $l5, $l2);
$t5 = $l3 + 76; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { break 1; }
$t7 = $l3 + 92; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l3 + 64; $t9 = unpack('V', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 84; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 56; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l3 + 76; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 48; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3 + 68; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 40; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l3 + 96; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l3 + 128; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l3 + 104; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 136; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l1 + 16; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = ((unpack('V', $__astroCompiler_M, $t25)[1]) === 0);
if ($t26) { break 1; }
C3422::f3422(($l3 + 112) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
C1075::f1075(($l3 + 32) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, $l2);
$t27 = $l3 + 36; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
C2730::f2730(($l3 + 128) & 0xFFFFFFFF, 0, 7, unpack('V', $__astroCompiler_M, $t27)[1]);
C3422::f3422(($l3 + 68) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
C1075::f1075(($l3 + 24) & 0xFFFFFFFF, ($l3 + 68) & 0xFFFFFFFF, $l2);
$t28 = $l2 + 352; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 28; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C1096::f1096(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t28)[1], unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1], 7, unpack('V', $__astroCompiler_M, $t31)[1], ($l3 + 128) & 0xFFFFFFFF);
$t32 = $l2 + 352; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 20; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C1395::f1395(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t32)[1], unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1], 15, unpack('V', $__astroCompiler_M, $t35)[1]);
$t36 = $l3 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l0 = unpack('V', $__astroCompiler_M, $t36)[1];
do {
do {
$t37 = $l2 + 340; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l4 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4; if ($t38 < 0 || $t38 + 2 > $__astroCompiler_N) __oob($t38);
$t39 = (((ord($__astroCompiler_M[$t38]) | (ord($__astroCompiler_M[$t38 + 1]) << 8))) + 4294967134) & 0xFFFFFFFF;
if ($t39 === 0) { break 1; } elseif ($t39 === 1) { break 2; } elseif ($t39 === 2) { break 2; } elseif ($t39 === 3) { break 2; } elseif ($t39 === 4) { break 1; } else { break 2; }
} while (false);
$t40 = $l4 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l1 = unpack('V', $__astroCompiler_M, $t40)[1];
} while (false);
C1318::f1318(($l2 + 128) & 0xFFFFFFFF, $l1, 6, $l0);
} while (false);
$__astroCompiler_G0 = ($l3 + 144) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1110544);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
