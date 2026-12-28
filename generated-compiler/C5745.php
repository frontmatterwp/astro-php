<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5745 {
public static function f5745($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C5642::f5642(unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], $l1);
$l0 = $t2;
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t3)[1]), 24);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l1 === 0);
if ($t5) { break 2; }
do {
$t6 = (($l0 + 20) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 1);
if ($t7) { break 1; }
$t8 = C5744::f5744($l0, $l2);
$t9 = $t8;
if ($t9) { break 3; }
} while (false);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return (int)(($l1 !== 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
