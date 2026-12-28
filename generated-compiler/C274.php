<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C274 {
public static function f274($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C275::f275($l0);
return;
} while (false);
C276::f276(($l0 + 4) & 0xFFFFFFFF);
C140::f140(($l0 + 32) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
