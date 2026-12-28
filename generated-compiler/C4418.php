<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4418 {
public static function f4418($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$l3 = ($l2 + 4294967194) & 0xFFFFFFFF;
$t1 = ($l3 > 7);
if ($t1) { break 1; }
$t2 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 193;
if ($t2) { break 2; }
} while (false);
$t3 = ($l2 === 166);
if ($t3) { break 1; }
$t4 = C3619::f3619($l2);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = C4207::f4207($l2);
$l3 = $t6;
$t7 = ($l2 === 168);
if ($t7) { break 1; }
$t8 = $l3;
if ($t8) { break 1; }
$t9 = C4381::f4381($l0, $l1 ^ 1);
$s0 = $t9;
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
