<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4688 {
public static function f4688($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l1 < 2);
if ($t2) { break 2; }
$l4 = $l1 >> (1 & 31);
$l5 = ($l4 + $l2) & 0xFFFFFFFF;
$t3 = (($l0 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = (((unpack('V', $__astroCompiler_M, $t3)[1]) > $l3)) ? $l2 : $l5;
$l1 = ($l1 - $l4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = (($l0 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
return ($l2 + ((int)(((unpack('V', $__astroCompiler_M, $t4)[1]) <= $l3)))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
