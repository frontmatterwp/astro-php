<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C463 {
public static function f463($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 99; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 40; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 99; $t3 = (ord($__astroCompiler_M[$t0])) | (ord($__astroCompiler_M[$t1])); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
C462::f462($l0, ($l1 + 8) & 0xFFFFFFFF);
C342::f342($l0, ($l1 + 16) & 0xFFFFFFFF);
C461::f461($l0, ($l1 + 24) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
