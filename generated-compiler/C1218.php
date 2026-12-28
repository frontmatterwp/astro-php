<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1218 {
public static function f1218($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = (($l2 & 0xFFFFFFFF)) >> (25 & 31);
$t1 = (($l3 + $l1) & 0xFFFFFFFF); $t2 = $l4; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (((($l3 + ((unpack('V', $__astroCompiler_M, $t3)[1]) & (($l1 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t5 = $l4; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
