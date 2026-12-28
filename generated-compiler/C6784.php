<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6784 {
public static function f6784($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('P', $__astroCompiler_M, $t1)[1];
C6628::f6628(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, $l2);
$t2 = $l0 + 60; $t3 = 4294967295; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l0 + 8; $t5 = $l4; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l0; $t7 = $l3; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l1 + 68; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 68; $t10 = ord($__astroCompiler_M[$t8]); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
