<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11592 {
public static function f11592($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 1040) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
__fill($__astroCompiler_M, $l2, 0, 1024);
do {
$t0 = C11710::f11710($l0, $l2, 1024);
$t1 = (__s32($t0) < __s32(0));
if ($t1) { break 1; }
$t2 = C11711::f11711($l2);
$t3 = $l2 + 1028; $t4 = ($t2 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 1024; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 1032; $t8 = (383 << (32 & 63)) | ((($l2 + 1024) & 0xFFFFFFFF)); if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C11768::f11768(unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1], 1050647, ($l2 + 1032) & 0xFFFFFFFF);
$l1 = $t11;
$__astroCompiler_G0 = ($l2 + 1040) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
} while (false);
C11769::f11769(1235806, 37, 1235824);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
