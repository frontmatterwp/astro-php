<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8772 {
public static function f8772($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C7413::f7413($l0, $l1, $l2);
return;
} while (false);
C10194::f10194($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
