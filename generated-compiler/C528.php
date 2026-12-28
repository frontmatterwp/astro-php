<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C528 {
public static function f528($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 33; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l0; $t3 = (ord($__astroCompiler_M[$t0])) | (ord($__astroCompiler_M[$t1])); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = C6168::f6168($l1);
do {
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l2 === 0);
if ($t6) { break 1; }
C374::f374($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C411::f411($l0, unpack('V', $__astroCompiler_M, $t7)[1]);
do {
$t8 = $l1 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
C380::f380($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t10 = $l1 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C423::f423($l0, unpack('V', $__astroCompiler_M, $t10)[1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
