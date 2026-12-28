<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9150 {
public static function f9150($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 72; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (((unpack('V', $__astroCompiler_M, $t0)[1]) & $l2) !== $l2);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t2 = $l0 + 76; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (((unpack('V', $__astroCompiler_M, $t2)[1]) & $l2) !== $l2);
if ($t3) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t4 = C10106::f10106($l0, $l1);
return $t4 ^ 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
