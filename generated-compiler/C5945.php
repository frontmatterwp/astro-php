<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5945 {
public static function f5945($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
$t0 = ($l5 > $l3);
if ($t0) { break 1; }
$l6 = ($l2 + $l3) & 0xFFFFFFFF;
$l7 = ($l2 + $l5) & 0xFFFFFFFF;
$l3 = 0;
$l8 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t1 = ($l8 < $l7);
if ($t1) { break 1; }
$l9 = ($l6 - $l5) & 0xFFFFFFFF;
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l10 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = ($l2 + $l8) & 0xFFFFFFFF;
do {
$t4 = ($l6 !== $l3);
if ($t4) { break 1; }
$t5 = C5943::f5943($l1, $l4, $l5);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l3 = 1;
break 6;
} while (false);
$t7 = ($l1 >= $l9);
if ($t7) { break 4; }
$t8 = $l1; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = (($l7 + $l8) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l3 = ((((($l3 - (__mul32($l10, (ord($__astroCompiler_M[$t8]))))) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + (ord($__astroCompiler_M[$t9]))) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l3 = ((($l3 << (1 & 31)) & 0xFFFFFFFF) + (ord($__astroCompiler_M[$t10]))) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
} while (false);
$t11 = $l0 + 4; $t12 = $l8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
