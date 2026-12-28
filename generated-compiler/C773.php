<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C773 {
public static function f773($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l1 === $l2);
if ($t0) { break 1; }
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 2);
if ($t2) { break 1; }
$t3 = $l0 + 148; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 152; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C797::f797($l0, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1], $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
