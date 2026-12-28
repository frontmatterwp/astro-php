<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10911 {
public static function f10911($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C10912::f10912($l1);
$l1 = $t0;
$t1 = C10912::f10912($l2);
$l2 = $t1;
$t2 = C10912::f10912($l3);
$t3 = $l0 + 8; $t4 = $t2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
__stb($__astroCompiler_M, $t3, pack('g', $t4));
$t5 = $l0 + 4; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
__stb($__astroCompiler_M, $t5, pack('g', $t6));
$t7 = $l0; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
__stb($__astroCompiler_M, $t7, pack('g', $t8));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
