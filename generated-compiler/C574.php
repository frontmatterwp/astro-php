<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C574 {
public static function f574($l0, $l1, $l2, $l3) {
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
$l15 = 0;
$l4 = ((__mul32($l1, 12)) + 4294967284) & 0xFFFFFFFF;
$l5 = ($l2 + $l4) & 0xFFFFFFFF;
$l6 = ($l0 + $l4) & 0xFFFFFFFF;
$l7 = $l1 >> (1 & 31);
$l4 = ($l0 + (__mul32($l7, 12))) & 0xFFFFFFFF;
$l8 = ($l4 + 4294967284) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = $l7;
if ($t0) { break 1; }
$l8 = ($l8 + 12) & 0xFFFFFFFF;
do {
$t1 = (($l1 & 1) === 0);
if ($t1) { break 1; }
$l5 = (int)(($l0 < $l8));
$l7 = ($l5) ? $l0 : $l4;
$t2 = $l7 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l7; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l2; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$l4 = ($l4 + (__mul32(((int)(($l0 >= $l8))), 12))) & 0xFFFFFFFF;
$l0 = ($l0 + (__mul32($l5, 12))) & 0xFFFFFFFF;
} while (false);
do {
$t8 = ($l0 !== $l8);
if ($t8) { break 1; }
$t9 = ($l4 === (($l6 + 12) & 0xFFFFFFFF));
if ($t9) { break 4; }
} while (false);
C11831::f11831();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l10 = unpack('V', $__astroCompiler_M, $t11)[1];
$l11 = (int)(($l9 < $l10));
$l12 = ($l11) ? $l4 : $l0;
$t12 = $l12; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l2; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l12 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l2 + 8; $t17 = unpack('V', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l12 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l13 = unpack('V', $__astroCompiler_M, $t19)[1];
$l14 = (int)(($l12 < $l13));
$l15 = ($l14) ? $l8 : $l6;
$t20 = $l15; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l5; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l15 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l5 + 8; $t25 = unpack('V', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l8 = ($l8 + (($l14) ? 4294967284 : 0)) & 0xFFFFFFFF;
$l6 = ($l6 + ((($l12 >= $l13)) ? 4294967284 : 0)) & 0xFFFFFFFF;
$l0 = ($l0 + (__mul32(((int)(($l9 >= $l10))), 12))) & 0xFFFFFFFF;
$l4 = ($l4 + (__mul32($l11, 12))) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
