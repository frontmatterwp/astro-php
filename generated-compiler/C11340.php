<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11340 {
public static function f11340($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 0;
$t0 = C11351::f11351(4);
$l7 = $t0;
$l8 = $l3;
$l9 = $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t1 = ($l6 === $l2);
if ($t1) { break 1; }
$l10 = 0;
$l11 = $l8;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l10 === 1);
if ($t2) { break 3; }
C11358::f11358($l0, ($l9 + $l10) & 0xFFFFFFFF, 1, $l11, $l7);
$l11 = ($l11 + $l7) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C799::f799(($l5 + 8) & 0xFFFFFFFF, $l2, $l1, $l2, 1221056);
$t3 = $l5 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l10 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l11 = unpack('V', $__astroCompiler_M, $t4)[1];
C799::f799($l5, __mul32($l7, $l2), $l3, $l4, 1221072);
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l5 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C11358::f11358($l0, $l11, $l10, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l8 = ($l8 + $l7) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
