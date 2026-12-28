<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5228 {
public static function f5228($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = -1;
do {
$t0 = __ltu64(-9007199254740993, ((unpack('q', pack('e', $l1))[1]) << (1 & 63)));
if ($t0) { break 1; }
$t1 = $l2 + 16; $t2 = $l1; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__stb($__astroCompiler_M, $t1, pack('e', $t2));
$l3 = 2;
} while (false);
$t3 = $l2 + 8; $t4 = $l3; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l2 + 24; $t6 = 0; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
C5148::f5148($l0, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
