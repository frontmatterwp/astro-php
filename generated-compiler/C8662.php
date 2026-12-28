<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8662 {
public static function f8662($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 1) & 0xFFFFFFFF;
$l4 = (($l3 >> (3 & 31)) + ((int)((($l3 & 7) !== 0)))) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$l6 = $l5;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
$t3 = $l6; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l10 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l6; $t5 = __add64(((__shru64(($l10 ^ -1), 7)) & 72340172838076673), ($l10 | 9187201950435737471)); if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t6 = ($l3 < 8);
if ($t6) { break 1; }
$t7 = $l5; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = (($l5 + $l3) & 0xFFFFFFFF); $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
break 2;
} while (false);
$t10 = ($l3 === 0);
if ($t10) { break 1; }
__copy($__astroCompiler_M, ($l5 + 8) & 0xFFFFFFFF, $l5, $l3);
} while (false);
$t11 = $l2 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$l6 = $l4;
$t12 = ($l6 === $l3);
if ($t12) { break 1; }
$l4 = ($l6 + 1) & 0xFFFFFFFF;
$t13 = $l0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = (($l5 + $l6) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) !== 128);
if ($t15) { continue 3; }
$l8 = ((($l5 - (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = (__indirect($l7, 'I32,I32,I32->I64'))($l1, $l0, $l6);
$l10 = $t16;
$t17 = C8668::f8668($l0, $l10);
$l5 = $t17;
$t18 = $l0 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l2 = unpack('V', $__astroCompiler_M, $t18)[1];
$l9 = $l2 & (($l10 & 0xFFFFFFFF));
$t19 = ((((($l6 - $l9) & 0xFFFFFFFF) ^ (($l5 - $l9) & 0xFFFFFFFF)) & $l2) < 8);
if ($t19) { break 3; }
$t20 = $l0; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = (($l2 + $l5) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l9 = ord($__astroCompiler_M[$t21]);
C1218::f1218($l0, $l5, $l10);
$l5 = ((($l2 - (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
$t22 = ($l9 === 255);
if ($t22) { break 1; }
C3381::f3381($l8, $l5, 1);
continue 2;
} while (false);
break;
}
$t23 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l2 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = (($l2 + $l6) & 0xFFFFFFFF); $t25 = 255; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$t26 = $l0 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (((($l2 + ((unpack('V', $__astroCompiler_M, $t26)[1]) & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l5; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
continue 3;
} while (false);
$t32 = $l0 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l6 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l0 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l0 + 8; $t35 = (((($l6 < 8)) ? $l6 : (__mul32(((($l6 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - (unpack('V', $__astroCompiler_M, $t33)[1])) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
return;
} while (false);
C1218::f1218($l0, $l6, $l10);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
