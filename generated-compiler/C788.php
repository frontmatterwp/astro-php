<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C788 {
public static function f788($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 404; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 >= $l4);
if ($t1) { break 1; }
$t2 = ($l2 > $l4);
if ($t2) { break 1; }
$t3 = $l0 + 400; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C691::f691(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t3)[1], $l4, $l1, $l2, 1084100);
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
