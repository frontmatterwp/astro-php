<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6540 {
public static function f6540($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C6693::f6693(unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = C6541::f6541(($l0 + 12) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = $l0 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l0 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$l2 = (int)((($l0 | $l1) === 0));
$t8 = ($l0 === 0);
if ($t8) { break 1; }
$t9 = ($l1 === 0);
if ($t9) { break 1; }
$t10 = C6694::f6694(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t10;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
