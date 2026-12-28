<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2498 {
public static function f2498($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 40; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 60; $t3 = unpack('V', $__astroCompiler_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 44; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 52; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C1278::f1278($l0, (unpack('V', $__astroCompiler_M, $t7)[1]) ? ((($l3 >> (1 & 31)) + ($l3 & 1)) & 0xFFFFFFFF) : $l3, ($l0 + 16) & 0xFFFFFFFF);
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, $l1, 40);
$t8 = $l2 + 48; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = ($l2 + 84) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C2500::f2500(($l2 + 64) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$t10 = $l2 + 68; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 4294967295);
if ($t11) { break 2; }
$t12 = $l2 + 72; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l2 + 88; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l2 + 64; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('P', $__astroCompiler_M, $t15)[1];
$t16 = $l2 + 80; $t17 = $l4; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
C2501::f2501(($l2 + 100) & 0xFFFFFFFF, $l0, ($l4 & 0xFFFFFFFF), $l1);
C1510::f1510(($l2 + 100) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C2502::f2502(($l2 + 8) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
