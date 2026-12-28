<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C862 {
public static function f862($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = $l0 + 393; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C884::f884($l0, $l1, $l2, 1);
break 2;
} while (false);
$l2 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C820::f820($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
