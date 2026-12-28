<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3109 {
public static function f3109($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 224) & 0xFFFFFFFF;
$t2 = C1091::f1091($l1);
$t3 = C1092::f1092($t1, $t2);
$t4 = $t3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
return ((int)(($l1 !== 0))) & ((int)(((unpack('V', $__astroCompiler_M, $t5)[1]) === $l1)));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
