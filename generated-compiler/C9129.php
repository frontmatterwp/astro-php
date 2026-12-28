<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9129 {
public static function f9129($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
return ((((__divu((((unpack('V', $__astroCompiler_M, $t0)[1]) - (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF), 28)) + (unpack('V', $__astroCompiler_M, $t2)[1])) & 0xFFFFFFFF) + ((((unpack('V', $__astroCompiler_M, $t3)[1]) - (unpack('V', $__astroCompiler_M, $t4)[1])) & 0xFFFFFFFF) >> (3 & 31))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
