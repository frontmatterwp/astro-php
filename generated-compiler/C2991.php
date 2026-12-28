<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2991 {
public static function f2991($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
do {
do {
$t0 = $l1;
if ($t0) { break 1; }
$l1 = 3;
$l5 = 1095500;
break 2;
} while (false);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
} while (false);
C1018::f1018($l0, $l4, $l5, $l1, $l2, $l3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
