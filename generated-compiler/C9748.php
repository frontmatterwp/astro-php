<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9748 {
public static function f9748($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l5 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C9749::f9749(($l5 + 12) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = $l5 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) !== 4294967294);
if ($t2) { break 2; }
} while (false);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
C9733::f9733(($l5 + 8) & 0xFFFFFFFF, $l3);
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 0);
if ($t5) { break 1; }
$t6 = $l5 + 9; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l4 = (ord($__astroCompiler_M[$t6])) & 255;
$t7 = $l4 + 1214912; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = (ord($__astroCompiler_M[$t7])) & (ord($__astroCompiler_M[$t8]));
if ($t9) { break 1; }
$t10 = $l3 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 20; $t12 = ((unpack('V', $__astroCompiler_M, $t10)[1]) + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = ($l4 !== 123);
if ($t13) { break 1; }
C11463::f11463(2, $l3);
} while (false);
__copy($__astroCompiler_M, $l0, ($l5 + 12) & 0xFFFFFFFF, 36);
$__astroCompiler_G0 = ($l5 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
