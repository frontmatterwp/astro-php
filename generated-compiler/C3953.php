<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3953 {
public static function f3953($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 540; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C7113::f7113(unpack('V', $__astroCompiler_M, $t0)[1]);
C3573::f3573(($l0 + (($t1) ? 332 : 320)) & 0xFFFFFFFF, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
