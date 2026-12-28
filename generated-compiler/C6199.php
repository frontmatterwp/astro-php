<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6199 {
public static function f6199($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 1;
do {
$t0 = $l0 + 64; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) > 1);
if ($t1) { break 1; }
$l1 = 1;
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
$t4 = $l0 + 67; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l1 = ord($__astroCompiler_M[$t4]);
} while (false);
return $l1 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
