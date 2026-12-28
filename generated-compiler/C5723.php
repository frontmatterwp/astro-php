<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5723 {
public static function f5723($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
C5735::f5735($l0, $l1);
return $l2 ^ 4294967295;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
