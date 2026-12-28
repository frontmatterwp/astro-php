<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6768 {
public static function f6768($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = C6410::f6410(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 40; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 40; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t2])) !== (ord($__astroCompiler_M[$t3])));
if ($t4) { break 1; }
$t5 = $l0 + 41; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 41; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t5])) !== (ord($__astroCompiler_M[$t6])));
if ($t7) { break 1; }
$t8 = $l0 + 42; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 42; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t8])) !== (ord($__astroCompiler_M[$t9])));
if ($t10) { break 1; }
$t11 = C6282::f6282(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = C6279::f6279(($l0 + 20) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = C6467::f6467(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = C6280::f6280(($l0 + 28) & 0xFFFFFFFF, ($l1 + 28) & 0xFFFFFFFF);
$l2 = $t17;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
