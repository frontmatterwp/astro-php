<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11017 {
public static function f11017($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l3 + 4294967246) & 0xFFFFFFFF;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (($l4 > $l3)) ? 0 : $l4;
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = ($l4 + 4294967246) & 0xFFFFFFFF;
$t3 = ($t2 !== ((($l5 > $l4)) ? 0 : $l5));
if ($t3) { break 1; }
$l2 = 1;
$t4 = ($l3 > 50);
if ($t4) { break 1; }
$t5 = ($l4 >= 51);
if ($t5) { break 1; }
$t6 = C10103::f10103($l0, $l1);
$l2 = $t6;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
