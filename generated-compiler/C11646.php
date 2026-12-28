<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11646 {
public static function f11646() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l0 = 0;
$l1 = 0;
$l2 = 0;
$l0 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l0;
do {
do {
$t0 = C11648::f11648(($l0 + 12) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t1 = $t0;
if ($t1) { break 1; }
do {
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1;
if ($t3) { break 1; }
$l1 = 1280616;
break 3;
} while (false);
do {
do {
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t4 = ($l1 === 0);
if ($t4) { break 1; }
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C11716::f11716(unpack('V', $__astroCompiler_M, $t5)[1]);
$l2 = $t6;
$t7 = ($l2 === 0);
if ($t7) { break 1; }
$t8 = C11721::f11721($l1, 4);
$l1 = $t8;
$t9 = $l1;
if ($t9) { break 2; }
C11719::f11719($l2);
} while (false);
C11644::f11644(70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = C11647::f11647($l1, $l2);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
C11719::f11719($l2);
C11719::f11719($l1);
} while (false);
C11644::f11644(71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = 0 + 1280476; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$__astroCompiler_G0 = ($l0 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
