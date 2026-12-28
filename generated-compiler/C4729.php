<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4729 {
public static function f4729($l0, $l1, $l2) {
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
$l13 = 0;
$l14 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t4 = ($l6 !== $l1);
if ($t4) { break 1; }
$l1 = 0;
break 3;
} while (false);
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t5 = $l0 + 4; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l7 >= $l4);
if ($t8) { continue 1; }
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
$l7 = ($l5 + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = $l7 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 0);
if ($t12) { continue 1; }
$t13 = C6871::f6871(($l7 + 16) & 0xFFFFFFFF, $l8, $l9);
$l12 = $t13;
$t14 = $l3 + 4; $t15 = $l9; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3; $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 12; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l13 = __mul64(((__shru64($l12, 25)) & 127), 72340172838076673);
$t20 = $l7 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l9 = unpack('V', $__astroCompiler_M, $t20)[1];
$l8 = $l9 & (($l12 & 0xFFFFFFFF));
$t21 = $l3 + 8; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l7; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('V', $__astroCompiler_M, $t23)[1];
$l10 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = (($l7 + $l8) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$l14 = unpack('P', $__astroCompiler_M, $t24)[1];
$l12 = $l14 ^ $l13;
$l12 = (($l12 ^ -1) & (__add64($l12, -72340172838076673))) & -9187201950435737472;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l12 === 0);
if ($t25) { break 2; }
$l11 = ((((((__ctz64($l12)) & 0xFFFFFFFF)) >> (3 & 31)) + $l8) & 0xFFFFFFFF) & $l9;
$t26 = C4730::f4730(($l3 + 8) & 0xFFFFFFFF, $l11);
$t27 = $t26;
if ($t27) { break 3; }
$l12 = (__add64($l12, -1)) & $l12;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = (((int)(((($l14 & ($l14 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t28) { continue 3; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l8 = (($l8 + $l10) & 0xFFFFFFFF) & $l9;
continue 2;
} while (false);
break;
}
break;
}
$l1 = ((($l7 + (__mul32(((0 - $l11) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
