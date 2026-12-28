<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5397 {
public static function f5397($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = $l6;
$l8 = $l9;
$l10 = $l11;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t0 = ($l3 === $l4);
if ($t0) { break 1; }
$l11 = ($l3 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t1 = $l11; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l11 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = (((($l11 > $l2)) ? (($l11 - $l2) & 0xFFFFFFFF) : (($l2 - $l11) & 0xFFFFFFFF)) > $l5);
if ($t2) { continue 3; }
$t3 = (($l3 + 4294967288) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C7119::f7119($l6, $l11, $l1, $l2);
$l9 = $t4;
$t5 = $l9;
if ($t5) { break 2; }
$l7 = 0;
} while (false);
$t6 = $l0 + 4; $t7 = $l10; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
return;
} while (false);
$l12 = ((int)(($l7 !== 0))) & ((int)(($l9 >= $l8)));
$t10 = ($l9 > $l5);
if ($t10) { continue 1; }
$t11 = ($l12 === 0);
if ($t11) { continue 2; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
