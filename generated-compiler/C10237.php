<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10237 {
public static function f10237($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ((int)(($l3 !== 4294967295))) ^ ((int)(($l4 !== 4294967295)));
if ($t2) { break 1; }
$l2 = 1;
$t3 = ($l3 === 4294967295);
if ($t3) { break 1; }
$t4 = ($l4 === 4294967295);
if ($t4) { break 1; }
$t5 = C10103::f10103($l0, $l1);
$l2 = $t5;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
