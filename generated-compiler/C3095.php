<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3095 {
public static function f3095($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
return ((int)(__ltu64($l1, 51))) & (((__shru64(1971424348602367, $l1)) & 0xFFFFFFFF));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
