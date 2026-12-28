<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2844 {
public static function f2844($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = $l1 + 69; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$l5 = 15;
$t2 = C2832::f2832($l1, $l2, $l3);
$l2 = $t2;
break 2;
} while (false);
C2817::f2817(($l4 + 20) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$t3 = $l4 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 352; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2616::f2616(($l4 + 8) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1]);
$l5 = 48;
$t5 = $l4 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l4 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l2 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C2818::f2818(ord($__astroCompiler_M[$t5]), unpack('V', $__astroCompiler_M, $t6)[1], $l1, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], $l3);
$l2 = $t9;
} while (false);
$t10 = $l0 + 4; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l5; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
