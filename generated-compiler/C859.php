<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C859 {
public static function f859($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = ($l1 !== 255);
if ($t2) { break 2; }
$s0 = 1;
return $s0;
} while (false);
$t3 = $l0 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]) + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$s0 = (int)(((unpack('V', $__astroCompiler_M, $t4)[1]) === 0));
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
