<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7412 {
public static function f7412($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
C7489::f7489($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
return;
} while (false);
C7490::f7490($l0, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
