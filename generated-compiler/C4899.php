<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4899 {
public static function f4899($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; $t2 = ($l3 + 1) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((((unpack('V', $__astroCompiler_M, $t3)[1]) - $l3) & 0xFFFFFFFF) < 8);
if ($t4) { break 1; }
$t5 = $l3; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 8; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 28; $t9 = 2; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 24; $t11 = ((($l2 + 8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 20; $t13 = ($l2 + 8) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = C4739::f4739(($l2 + 20) & 0xFFFFFFFF);
$l3 = $t14;
$t15 = ($l3 === 0);
if ($t15) { break 2; }
$t16 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l3; $t18 = (ord($__astroCompiler_M[$t16])) | 32; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('P', $__astroCompiler_M, $t19)[1]) !== 8390322045806915388);
if ($t20) { break 1; }
C4839::f4839($l1, $l0);
C5201::f5201(($l0 + 160) & 0xFFFFFFFF, 1139768, 2);
$t21 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l1; $t23 = ((unpack('V', $__astroCompiler_M, $t21)[1]) + 6) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
