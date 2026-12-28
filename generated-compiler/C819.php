<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C819 {
public static function f819($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 8;
C767::f767(($l2 + 4) & 0xFFFFFFFF, 8);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = $l3;
if ($t0) { break 1; }
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 8; $t3 = unpack('V', $__astroCompiler_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l0; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t7 = ((($l1 & 0xFFFFFFFF)) & 31) + 1084600; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
C728::f728(($l2 + 4) & 0xFFFFFFFF, ord($__astroCompiler_M[$t7]));
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l1 = __shru64($l1, 5);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
