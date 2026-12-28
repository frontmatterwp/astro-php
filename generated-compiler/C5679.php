<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5679 {
public static function f5679($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 32; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = (int)(($l4 > 8));
$t2 = (($l1 + (($l5) ? 4 : 32)) & 0xFFFFFFFF); $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, $l1, 36);
$l1 = ($l5) ? $l3 : $l4;
$t4 = $l2 + 48; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 44; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C5680::f5680($l2, $l0, $l1);
$t8 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l2 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C7246::f7246(unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
$t10 = $l0 + 32; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$l4 = (int)(($l5 > 8));
$l6 = ($l4) ? (($l0 + 4) & 0xFFFFFFFF) : (($l0 + 32) & 0xFFFFFFFF);
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (($l0 + (($l4) ? 4 : 32)) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$l3 = ((($l4) ? (unpack('V', $__astroCompiler_M, $t11)[1]) : $l0) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l4) ? $l5 : 8;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t13 = ($l1 < $l5);
if ($t13) { break 1; }
$t14 = $l6; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
__copy($__astroCompiler_M, ($l2 + 52) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 44);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = C5373::f5373(($l2 + 52) & 0xFFFFFFFF);
$l1 = $t16;
$t17 = ($l1 === 0);
if ($t17) { break 2; }
C5681::f5681($l0, $l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5359::f5359(($l2 + 52) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t18 = C5373::f5373(($l2 + 8) & 0xFFFFFFFF);
$l4 = $t18;
$t19 = ($l4 === 0);
if ($t19) { break 1; }
$t20 = $l3; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t22 = $l6; $t23 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C5359::f5359(($l2 + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
