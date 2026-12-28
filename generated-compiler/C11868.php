<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11868 {
public static function f11868($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
do {
do {
$t0 = $l3 & 64;
if ($t0) { break 1; }
$t1 = ($l3 === 0);
if ($t1) { break 2; }
$l4 = $l3;
$l1 = ($l2 << ((((0 - $l3) & 0xFFFFFFFF)) & 63)) | (__shru64($l1, $l4));
$l2 = __shru64($l2, $l4);
break 2;
} while (false);
$l1 = __shru64($l2, $l3);
$l2 = 0;
} while (false);
$t2 = $l0; $t3 = $l1; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l0 + 8; $t5 = $l2; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
