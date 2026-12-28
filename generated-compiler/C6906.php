<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6906 {
public static function f6906($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$l0 = (((unpack('V', $__astroCompiler_M, $t1)[1]) - $l3) & 0xFFFFFFFF) >> (2 & 31);
$l0 = (($l2 < $l0)) ? $l2 : $l0;
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$l2 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l0 === 0);
if ($t6) { break 2; }
$t7 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l2; $t9 = unpack('V', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1; $t11 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
