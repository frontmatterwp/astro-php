<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6761 {
public static function f6761($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = $l0 + 25; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 25; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t3])) !== (ord($__astroCompiler_M[$t4])));
if ($t5) { break 1; }
$t6 = $l0 + 26; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 26; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t6])) !== (ord($__astroCompiler_M[$t7])));
if ($t8) { break 1; }
$t9 = C6410::f6410(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = C6280::f6280(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$l2 = $t11;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
