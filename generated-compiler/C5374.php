<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5374 {
public static function f5374($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1 + 40; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 36; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = ((((unpack('V', $__astroCompiler_M, $t0)[1]) - (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
C5604::f5604($l0, ($l1) ? $l1 : 4294967295);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
