<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11336 {
public static function f11336($l0, $l1, $l2, $l3, $l4) {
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
$l12 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = __divu($l2, 3);
$l7 = 0;
$t0 = C11351::f11351(3);
$l8 = $t0;
$l9 = $l3;
$l10 = $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t1 = ($l7 === $l6);
if ($t1) { break 1; }
$l11 = 0;
$l12 = $l9;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l11 === 3);
if ($t2) { break 3; }
C11356::f11356($l0, ($l10 + $l11) & 0xFFFFFFFF, 3, $l12, $l8);
$l12 = ($l12 + $l8) & 0xFFFFFFFF;
$l11 = ($l11 + 3) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C799::f799(($l5 + 8) & 0xFFFFFFFF, __mul32($l6, 3), $l1, $l2, 1221056);
$t3 = $l5 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l11 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l12 = unpack('V', $__astroCompiler_M, $t4)[1];
C799::f799($l5, __mul32($l8, $l6), $l3, $l4, 1221072);
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l5 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C11356::f11356($l0, $l12, $l11, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l9 = ($l9 + $l8) & 0xFFFFFFFF;
$l10 = ($l10 + 3) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
