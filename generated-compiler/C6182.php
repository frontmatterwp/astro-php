<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6182 {
public static function f6182($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = (((ord($__astroCompiler_M[$t0])) + 4294967272) & 0xFFFFFFFF) & 255;
$t1 = ($l1 >= 15);
if ($t1) { break 2; }
$t2 = (((31745 >> ($l1 & 31)) & 1) === 0);
if ($t2) { break 2; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 1160932; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l0 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + (ord($__astroCompiler_M[$t4]))) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
