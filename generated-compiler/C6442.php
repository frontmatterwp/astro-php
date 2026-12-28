<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6442 {
public static function f6442($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($l0 + 4) & 0xFFFFFFFF;
$l4 = ($l1 + 4) & 0xFFFFFFFF;
$l5 = 1;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C6264::f6264($l3, $l4, $l2);
break 2;
} while (false);
C6242::f6242($l3, $l4, $l2);
$l5 = 0;
} while (false);
$t2 = $l0; $t3 = $l5; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
