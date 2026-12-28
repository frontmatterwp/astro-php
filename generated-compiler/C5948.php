<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5948 {
public static function f5948($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l2 = (1 << ((ord($__astroCompiler_M[$t1])) & 63)) | $l2;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
