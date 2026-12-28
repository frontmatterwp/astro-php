<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5943 {
public static function f5943($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t0 = ($l2 > 3);
if ($t0) { break 1; }
$l3 = 1;
do {
$t1 = ($l2 <= 1);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$t3 = $l1; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$t4 = (((ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8))) !== ((ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8))));
if ($t4) { break 3; }
$l2 = ($l2 + 4294967294) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l0 = ($l0 + 2) & 0xFFFFFFFF;
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 3; }
$t6 = $l0; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$s0 = (int)(((ord($__astroCompiler_M[$t6])) === (ord($__astroCompiler_M[$t7]))));
return $s0;
} while (false);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { break 3; }
} while (false);
$l3 = 0;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
