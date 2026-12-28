<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6422 {
public static function f6422($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C6289::f6289(((unpack('V', $__astroCompiler_M, $t0)[1]) + 16) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t1)[1]) + 16) & 0xFFFFFFFF);
return $t2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
