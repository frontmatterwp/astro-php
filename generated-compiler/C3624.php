<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3624 {
public static function f3624($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('P', $__astroCompiler_M, $t0)[1];
return ((int)((((((($l1 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF) & 255) < 88))) & ((int)((($l1 & 256) === 0)));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
