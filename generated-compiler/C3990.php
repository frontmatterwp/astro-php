<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3990 {
public static function f3990($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 64; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 64; $t2 = 0; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l1 + 72; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 72; $t5 = 0; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l0 + 8; $t7 = ($l4 & -256) | ($l2 & 255); if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l1 + 56; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 48; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0; $t11 = $l3 | (((((unpack('V', $__astroCompiler_M, $t8)[1]) - (unpack('V', $__astroCompiler_M, $t9)[1])) & 0xFFFFFFFF)) << (32 & 63)); if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
