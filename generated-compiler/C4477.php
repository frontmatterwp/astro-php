<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4477 {
public static function f4477($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 212; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C7113::f7113(unpack('V', $__astroCompiler_M, $t0)[1]);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 64; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ($l0 + 164) & 0xFFFFFFFF;
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
$t5 = C4478::f4478($l0, ($l1 + $l0) & 0xFFFFFFFF);
C3573::f3573($t4, $t5);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
