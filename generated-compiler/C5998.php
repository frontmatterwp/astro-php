<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5998 {
public static function f5998($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = (((unpack('V', $__astroCompiler_M, $t1)[1]) === 4294967294)) ? (unpack('V', $__astroCompiler_M, $t0)[1]) : $l1;
$t2 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = unpack('V', $__astroCompiler_M, $t4)[1];
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== 1);
if ($t7) { break 2; }
} while (false);
C5999::f5999($l0, $l1, (__ltu64($l2, 137438953472)) ? (((__shru64($l2, 5)) & 0xFFFFFFFF)) : 4294967295, (($l2 & 0xFFFFFFFF)) & 31);
return;
} while (false);
C5994::f5994($l0, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
