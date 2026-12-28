<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7314 {
public static function f7314($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 976; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l0 + 976; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = (($l3 + (ord($__astroCompiler_M[$t1]))) & 0xFFFFFFFF) >> (1 & 31);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = (($l3 & 255) < $l4);
if ($t2) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = (($l3 & 255) <= $l4);
if ($t3) { break 4; }
C7275::f7275(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
C7287::f7287($l0, ($l2 + 8) & 0xFFFFFFFF);
$t4 = $l1 + 976; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7310::f7310(($l2 + 8) & 0xFFFFFFFF, $l0);
C7256::f7256($l1, 0, ($l2 + 8) & 0xFFFFFFFF);
$t5 = $l1 + 976; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l3 = ord($__astroCompiler_M[$t5]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
