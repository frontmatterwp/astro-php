<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C759 {
public static function f759($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 560) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C756::f756(($l4 + 8) & 0xFFFFFFFF, $l2, $l3);
do {
do {
$t0 = $l4 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C754::f754($l0, ($l4 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
C4846::f4846(($l4 + 32) & 0xFFFFFFFF);
C4849::f4849(($l4 + 436) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, $l1);
$t2 = $l4 + 440; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l4 + 444; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C7174::f7174($l4, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
$t4 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l4 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C636::f636(($l4 + 20) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
C20::f20(($l4 + 436) & 0xFFFFFFFF);
do {
$t6 = $l4 + 460; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
C310::f310(($l4 + 460) & 0xFFFFFFFF);
} while (false);
C299::f299(($l4 + 448) & 0xFFFFFFFF);
$t8 = $l4 + 56; $t9 = 0; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$t10 = $l4 + 20; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l4 + 32; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l4 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l4 + 40; $t15 = unpack('V', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l4 + 44; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C755::f755(($l0 + 48) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l4 + 560) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
