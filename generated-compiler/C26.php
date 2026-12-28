<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C26 {
public static function f26($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C11382::f11382(unpack('V', $__astroCompiler_M, $t0)[1], $l2, $l3);
$t1 = $l0; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
