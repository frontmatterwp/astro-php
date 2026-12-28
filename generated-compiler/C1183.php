<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1183 {
public static function f1183($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l4 === $l5);
if ($t2) { break 2; }
$l6 = ($l4 + 20) & 0xFFFFFFFF;
$t3 = $l1; $t4 = $l6; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = (($l4 + 8) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l7 = ord($__astroCompiler_M[$t5]);
$t6 = ($l7 === 255);
if ($t6) { break 2; }
$t7 = (($l4 + 12) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C1409::f1409($l3, $l7, unpack('V', $__astroCompiler_M, $t7)[1]);
$t8 = $l3; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 255);
if ($t9) { break 2; }
do {
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ($l4 !== (unpack('V', $__astroCompiler_M, $t11)[1]));
if ($t12) { break 1; }
C1410::f1410($l0, $l1);
} while (false);
$t13 = $l0 + 4; $t14 = ($l4 + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t16 = $l3; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l4; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l3 + 8; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l4 + 8; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$l4 = $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1411::f1411($l1);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
