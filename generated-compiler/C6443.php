<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6443 {
public static function f6443($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 1);
if ($t2) { break 1; }
$t3 = $l2 & 1;
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = $l2 & 1;
if ($t4) { break 2; }
$t5 = C6289::f6289(($l0 + 12) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
$s0 = $t5;
return $s0;
} while (false);
$t6 = C6429::f6429(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t6;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
