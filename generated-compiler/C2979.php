<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2979 {
public static function f2979($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l4 = 255;
$l5 = 0;
do {
$t0 = $l2 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = C6199::f6199($l2);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = $l2 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 0);
if ($t5) { break 1; }
$l4 = 255;
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = (((((ord($__astroCompiler_M[$t7])) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t8) { break 1; }
$l4 = 6;
$t9 = C2980::f2980($l1, ($l2 + 8) & 0xFFFFFFFF, $l3);
$l5 = $t9;
} while (false);
$t10 = $l0 + 4; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
