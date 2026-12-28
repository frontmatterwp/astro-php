<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C730 {
public static function f730($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
return ((__shru64(8606974720, ((((ord($__astroCompiler_M[$t0])) << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
