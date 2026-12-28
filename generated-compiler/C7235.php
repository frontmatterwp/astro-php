<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7235 {
public static function f7235($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C7286::f7286($l1, ((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF);
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return ($l0 + 1) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
