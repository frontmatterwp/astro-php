<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9900 {
public static function f9900($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$l0 = (($l0 > 1)) ? (($l0 + 4294967272) & 0xFFFFFFFF) : 4294967283;
return (($l0 < 4)) ? (33619968 >> ((($l0 << (3 & 31)) & 0xFFFFFFFF) & 31)) : 4294967295;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
