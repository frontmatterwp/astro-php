<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2189 {
public static function f2189($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 6);
if ($t4) { break 2; }
$t5 = (($l4 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l6 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 15);
if ($t7) { break 2; }
$t8 = $l6 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l6 + 8; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 9);
if ($t10) { break 2; }
C2172::f2172($l0, ($l6 + 20) & 0xFFFFFFFF);
$t11 = C3057::f3057($l0);
$l4 = $t11;
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = (unpack('V', $__astroCompiler_M, $t12)[1]) + 352; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C1395::f1395($l2, unpack('V', $__astroCompiler_M, $t13)[1], 0, 0, 12, $l4);
$t14 = $l2 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C2730::f2730($l1, $l5, 6, unpack('V', $__astroCompiler_M, $t14)[1]);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C2223::f2223($l0, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
