<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10835 {
public static function f10835($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = (int)(((unpack('V', $__astroCompiler_M, $t0)[1]) > 1));
$l3 = ($l2) ? (($l0 + 4) & 0xFFFFFFFF) : (($l0 + 16) & 0xFFFFFFFF);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = ($l2) ? (unpack('V', $__astroCompiler_M, $t1)[1]) : $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l1 < $l0);
if ($t3) { break 1; }
return;
} while (false);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t4 = $l3; $t5 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C9427::f9427(($l2 + (($l0 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
