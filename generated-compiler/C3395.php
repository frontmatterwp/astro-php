<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3395 {
public static function f3395($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C5249::f5249(($l3 + 24) & 0xFFFFFFFF, $l0);
do {
do {
do {
$t0 = $l3 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 72; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$l5 = ($l0 + 60) & 0xFFFFFFFF;
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = C3396::f3396($l6, $l7);
$t6 = C3397::f3397($l5, $t5, $l6, $l7);
$l1 = $t6;
$t7 = ($l1 === 0);
if ($t7) { break 1; }
$l8 = ($l1 + 4294967284) & 0xFFFFFFFF;
$t8 = $l8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l9 = unpack('V', $__astroCompiler_M, $t8)[1];
$l10 = ((($l1) ? (($l1 + 4294967268) & 0xFFFFFFFF) : 0) + 12) & 0xFFFFFFFF;
C5931::f5931(($l3 + 16) & 0xFFFFFFFF, $l10);
$t9 = $l3 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l3 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l11 = unpack('V', $__astroCompiler_M, $t10)[1];
do {
do {
do {
$t11 = ($l9 !== 1);
if ($t11) { break 1; }
$t12 = ($l1 === 0);
if ($t12) { break 5; }
$t13 = $l11; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t13)[1]) === (unpack('V', $__astroCompiler_M, $t14)[1]));
if ($t15) { break 2; }
C3398::f3398(0, $l11, $l2, 0, $l1, 1113000);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$l1 = 0;
$l0 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = ($l6 === $l1);
if ($t17) { break 2; }
$t18 = (($l11 + $l1) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) === $l7);
if ($t19) { break 3; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1113016);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l10);
$t20 = $l3 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l11 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l0 >= $l11);
if ($t21) { break 5; }
$t22 = $l3 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l0 = unpack('V', $__astroCompiler_M, $t22)[1];
C5931::f5931($l3, $l10);
$t23 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l11 = ((unpack('V', $__astroCompiler_M, $t24)[1]) + 4294967295) & 0xFFFFFFFF;
$t25 = (((unpack('V', $__astroCompiler_M, $t23)[1]) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l6 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l8; $t27 = $l11; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = (($l0 + $l1) & 0xFFFFFFFF); $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 2;
} while (false);
$t30 = C3396::f3396($l6, $l7);
$t31 = C3397::f3397($l5, $t30, $l6, $l7);
$l6 = $t31;
$t32 = ($l6 === 0);
if ($t32) { break 1; }
$l1 = 128;
do {
$t33 = $l0 + 60; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l11 = unpack('V', $__astroCompiler_M, $t33)[1];
$l6 = __divs32((($l11 - $l6) & 0xFFFFFFFF), 28);
$l7 = ($l11 + $l6) & 0xFFFFFFFF;
$t34 = $l7; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$l12 = unpack('P', $__astroCompiler_M, $t34)[1];
$t35 = $l0 + 64; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l11 = ($l11 + ((($l6 + 4294967288) & 0xFFFFFFFF) & (unpack('V', $__astroCompiler_M, $t35)[1]))) & 0xFFFFFFFF;
$t36 = $l11; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = (((__ctz64((($l12 & ($l12 << (1 & 63))) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
$l12 = unpack('P', $__astroCompiler_M, $t36)[1];
$t38 = ((($t37 + ((((__clz64((($l12 & ($l12 << (1 & 63))) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31))) & 0xFFFFFFFF) > 7);
if ($t38) { break 1; }
$t39 = $l0 + 68; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 68; $t41 = ((unpack('V', $__astroCompiler_M, $t39)[1]) + 1) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = 255;
} while (false);
$t42 = $l7; $t43 = $l1; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = $l0 + 72; $t45 = ($l4 + 4294967295) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = (($l11 + 8) & 0xFFFFFFFF); $t47 = $l1; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1112968);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(0, 0, 1112984);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l0, $l11, 1113268);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
