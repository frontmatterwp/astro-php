<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11721 {
public static function f11721($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0;
if ($t0) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l3 = __mul64($l0, $l1);
$l2 = ($l3 & 0xFFFFFFFF);
$t1 = (($l1 | $l0) < 65536);
if ($t1) { break 1; }
$l2 = (((((__shru64($l3, 32)) & 0xFFFFFFFF)) !== 0)) ? 4294967295 : $l2;
} while (false);
do {
$t2 = C11717::f11717($l2);
$l0 = $t2;
$t3 = ($l0 === 0);
if ($t3) { break 1; }
$t4 = (($l0 + 4294967292) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (((ord($__astroCompiler_M[$t4])) & 3) === 0);
if ($t5) { break 1; }
$t6 = ($l2 === 0);
if ($t6) { break 1; }
__fill($__astroCompiler_M, $l0, 0, $l2);
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
