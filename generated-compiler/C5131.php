<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5131 {
public static function f5131($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 48; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 56; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C5105::f5105($l1, ($l1 + (((unpack('V', $__astroCompiler_M, $t3)[1]) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$s0 = $t4;
return $s0;
} while (false);
$l2 = 0;
do {
$t5 = $l0 + 88; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l1 === 0);
if ($t6) { break 1; }
$t7 = $l0 + 84; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = ((((unpack('V', $__astroCompiler_M, $t7)[1]) + (__mul32($l1, 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$t8 = ($l0 === 0);
if ($t8) { break 1; }
$t9 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l2 = unpack('V', $__astroCompiler_M, $t9)[1];
} while (false);
return ($l2 + (__mul32($l1, 12))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
