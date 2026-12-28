<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7307 {
public static function f7307($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 1024) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l1 + 976; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 > $l4);
if ($t1) { break 1; }
$t2 = $l3 + 976; $t3 = 0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l2 === $l4);
if ($t4) { break 2; }
C7275::f7275(($l3 + 984) & 0xFFFFFFFF, $l1, $l2);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
C7287::f7287($l3, ($l3 + 984) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__astroCompiler_M, $l0, $l3, 984);
$__astroCompiler_G0 = ($l3 + 1024) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1196880, 35, 1197048);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
