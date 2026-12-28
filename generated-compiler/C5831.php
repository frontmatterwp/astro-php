<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5831 {
public static function f5831($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
do {
$t0 = ($l2 >= $l1);
if ($t0) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t1 = ($l3 >= $l1);
if ($t1) { break 2; }
$l4 = ($l2 + 2) & 0xFFFFFFFF;
$t2 = ($l4 >= $l1);
if ($t2) { break 3; }
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t3 = ($l5 < $l1);
if ($t3) { break 4; }
C11779::f11779($l5, $l1, 1153296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l2, $l1, 1153248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l3, $l1, 1153264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l4, $l1, 1153280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = (($l0 + $l3) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (($l0 + $l2) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (($l0 + $l4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (($l0 + $l5) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
return (((((ord($__astroCompiler_M[$t4])) << (8 & 31)) & 0xFFFFFFFF) | (ord($__astroCompiler_M[$t5]))) | (((ord($__astroCompiler_M[$t6])) << (16 & 31)) & 0xFFFFFFFF)) | (((ord($__astroCompiler_M[$t7])) << (24 & 31)) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
