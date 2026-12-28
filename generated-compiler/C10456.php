<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10456 {
public static function f10456($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$s0 = unpack('V', $__astroCompiler_M, $t2)[1];
return $s0;
} while (false);
C7422::f7422($l0);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
