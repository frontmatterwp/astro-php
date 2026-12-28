<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5852 {
public static function f5852($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = C5850::f5850($l1);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C5820::f5820(1153413, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
C5648::f5648($l1, $t4);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
