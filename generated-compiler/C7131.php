<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7131 {
public static function f7131($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = $l0 + 11; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = C7130::f7130($l0, $l2);
$t4 = $t3;
if ($t4) { break 2; }
C7133::f7133(($l3 + 8) & 0xFFFFFFFF, $l0);
$t5 = $l3 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$l7 = ($l4 + 4294967104) & 0xFFFFFFFF;
$l4 = (($l4 > 215)) ? $l5 : ((($l7 < 12)) ? $l7 : 12);
$l5 = ($l4 + $l2) & 0xFFFFFFFF;
$t6 = ($l5 < $l4);
if ($t6) { break 3; }
$t7 = ($l5 > $l6);
if ($t7) { break 3; }
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C3376::f3376(((unpack('V', $__astroCompiler_M, $t8)[1]) + $l4) & 0xFFFFFFFF, $l2, $l1, $l2, 1194832);
C7134::f7134($l0, $l5);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C7126::f7126(1194800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770($l4, $l5, $l6, 1194816);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
