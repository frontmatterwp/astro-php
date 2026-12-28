<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C586 {
public static function f586($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
do {
do {
do {
do {
$t0 = ($l1 < 33);
if ($t0) { break 1; }
do {
$t1 = ($l4 !== 4294967295);
if ($t1) { break 1; }
C327::f327($l0, $l1, $l2, $l3, 1, $l6);
break 3;
} while (false);
$l8 = $l1 >> (3 & 31);
$l9 = ($l0 + (__mul32($l8, 84))) & 0xFFFFFFFF;
$l10 = ($l0 + (__mul32($l8, 48))) & 0xFFFFFFFF;
$t2 = ($l1 < 64);
if ($t2) { break 3; }
$t3 = C568::f568($l0, $l10, $l9, $l8, $l6);
$l9 = $t3;
break 4;
} while (false);
C580::f580($l0, $l1, $l2, $l3, $l6);
} while (false);
$__astroCompiler_G0 = ($l7 + 32) & 0xFFFFFFFF;
return;
} while (false);
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l10; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l11 = unpack('V', $__astroCompiler_M, $t5)[1];
$l12 = (int)(($l8 < $l11));
$t6 = $l9; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l13 = unpack('V', $__astroCompiler_M, $t6)[1];
$l9 = ($l12 ^ ((int)(($l8 < $l13)))) ? $l0 : (($l12 ^ ((int)(($l11 < $l13)))) ? $l9 : $l10);
} while (false);
$t7 = $l9 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l7 + 8; $t9 = unpack('V', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l9; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l7; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$l10 = __divu((($l9 - $l0) & 0xFFFFFFFF), 12);
do {
do {
$t13 = ($l5 === 0);
if ($t13) { break 1; }
$t14 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l9; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t14)[1]) >= (unpack('V', $__astroCompiler_M, $t15)[1]));
if ($t16) { break 2; }
} while (false);
$t17 = C594::f594($l0, $l1, $l2, $l3, $l10, 0, $l7);
$l9 = $t17;
$t18 = ($l9 === 0);
if ($t18) { break 1; }
C585::f585(($l7 + 16) & 0xFFFFFFFF, $l0, $l1, $l9, 1081544);
$t19 = $l7 + 20; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l7 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l0 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l7 + 24; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l7 + 28; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C586::f586(unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1], $l2, $l3, $l4, $l7, $l6);
continue 2;
} while (false);
do {
$t23 = C593::f593($l0, $l1, $l2, $l3, $l10, 1, $l7);
$l9 = $t23;
$t24 = ($l1 < $l9);
if ($t24) { break 1; }
$l1 = ($l1 - $l9) & 0xFFFFFFFF;
$l0 = ($l0 + (__mul32($l9, 12))) & 0xFFFFFFFF;
$l5 = 0;
continue 2;
} while (false);
break;
}
C11770::f11770($l9, $l1, $l1, 1081560);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
