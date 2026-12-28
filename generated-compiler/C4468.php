<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4468 {
public static function f4468($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l8 = 0;
$l9 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l8 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l8 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l9 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l9 < 64);
if ($t2) { break 1; }
$l9 = (($l9 + 4294967232) & 0xFFFFFFFF) & 4294967292;
$t3 = $l8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ($l9 < (unpack('V', $__astroCompiler_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l8 + 16; $t6 = $l9; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = C7214::f7214($l0, 4, 64);
$l9 = $t7;
$t8 = $l9;
if ($t8) { break 1; }
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l9 + 4; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l9; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
__copy($__astroCompiler_M, ($l9 + 8) & 0xFFFFFFFF, $l3, 36);
$t13 = $l9 + 61; $t14 = $l7; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l9 + 60; $t16 = $l6; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l9 + 52; $t18 = 4294967295; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l9 + 48; $t20 = $l5; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l9 + 44; $t22 = $l4; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
return $l9;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
