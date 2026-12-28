<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4841 {
public static function f4841($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C4838::f4838($l0, $l1);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l1 + 160) & 0xFFFFFFFF;
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C5201::f5201($t2, $l1, ((unpack('V', $__astroCompiler_M, $t3)[1]) - $l1) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
