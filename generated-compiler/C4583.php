<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4583 {
public static function f4583($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = 0;
$t0 = C4593::f4593(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t1 = $t0;
if ($t1) { break 2; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l3 = ord($__astroCompiler_M[$t2]);
do {
do {
do {
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 1; } else { break 2; }
} while (false);
$s0 = (int)((($l3 & 255) === 2));
return $s0;
} while (false);
$t5 = $l3 & 255;
if ($t5) { break 3; }
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C4582::f4582(((unpack('V', $__astroCompiler_M, $t6)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t7)[1]) + 8) & 0xFFFFFFFF);
$l2 = $t8;
break 3;
} while (false);
$t9 = (($l3 & 255) !== 1);
if ($t9) { break 2; }
$t10 = $l1 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l0 = unpack('V', $__astroCompiler_M, $t11)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
