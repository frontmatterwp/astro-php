<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8676 {
public static function f8676($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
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
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 1) & 0xFFFFFFFF;
$l5 = (($l4 >> (3 & 31)) + ((int)((($l4 & 7) !== 0)))) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$l7 = $l6;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = $l5;
if ($t2) { break 1; }
do {
do {
$t3 = ($l4 < 8);
if ($t3) { break 1; }
$t4 = $l6; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = (($l6 + $l4) & 0xFFFFFFFF); $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
break 2;
} while (false);
$t7 = ($l4 === 0);
if ($t7) { break 1; }
__copy($__astroCompiler_M, ($l6 + 8) & 0xFFFFFFFF, $l6, $l4);
} while (false);
$t8 = $l2 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$l7 = $l5;
$t9 = ($l7 === $l4);
if ($t9) { break 1; }
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = (($l6 + $l7) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) !== 128);
if ($t12) { continue 3; }
$l9 = ($l6 + (__mul32($l3, ($l7 ^ 4294967295)))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = (__indirect($l8, 'I32,I32,I32->I64'))($l1, $l0, $l7);
$l14 = $t13;
$t14 = C8674::f8674($l0, $l14);
$l2 = $t14;
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$l10 = ($l14 & 0xFFFFFFFF);
$l11 = $l6 & $l10;
$t16 = ((((($l7 - $l11) & 0xFFFFFFFF) ^ (($l2 - $l11) & 0xFFFFFFFF)) & $l6) < 8);
if ($t16) { break 3; }
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l11 = unpack('V', $__astroCompiler_M, $t17)[1];
$l12 = ($l11 + $l2) & 0xFFFFFFFF;
$t18 = $l12; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l13 = ord($__astroCompiler_M[$t18]);
$l10 = $l10 >> (25 & 31);
$t19 = $l12; $t20 = $l10; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (((((unpack('V', $__astroCompiler_M, $t21)[1]) + ((($l2 + 4294967288) & 0xFFFFFFFF) & $l6)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t23 = $l10; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$l6 = ($l11 + (__mul32($l3, ($l2 ^ 4294967295)))) & 0xFFFFFFFF;
do {
$t24 = ($l13 !== 255);
if ($t24) { break 1; }
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l2 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (((unpack('V', $__astroCompiler_M, $t26)[1]) + $l7) & 0xFFFFFFFF); $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = (((((unpack('V', $__astroCompiler_M, $t29)[1]) + ($l2 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t31 = 255; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = ($l3 === 0);
if ($t32) { continue 5; }
__copy($__astroCompiler_M, $l6, $l9, $l3);
continue 5;
} while (false);
C10806::f10806($l9, $l6, $l3);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l0 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l0 + 12; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 8; $t36 = (((($l7 < 8)) ? $l7 : (__mul32(((($l7 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - (unpack('V', $__astroCompiler_M, $t34)[1])) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
return;
} while (false);
$t37 = $l0; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l2 = $l10 >> (25 & 31);
$t38 = (((unpack('V', $__astroCompiler_M, $t37)[1]) + $l7) & 0xFFFFFFFF); $t39 = $l2; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = $l0; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = (((((unpack('V', $__astroCompiler_M, $t40)[1]) + ($l6 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t42 = $l2; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l7; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$l14 = unpack('P', $__astroCompiler_M, $t43)[1];
$t44 = $l7; $t45 = __add64(((__shru64(($l14 ^ -1), 7)) & 72340172838076673), ($l14 | 9187201950435737471)); if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
